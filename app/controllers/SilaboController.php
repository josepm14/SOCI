<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\AuditLogger;
use App\Core\Controller;
use App\Models\DocumentoAcademicoModel;
use App\Services\GuardrailParser;
use App\Services\RagService;

/**
 * Controlador de Generación Asistida y Edición de Sílabo Institucional (HU-08 / Mockups 14.5, 14.6 y 14.7)
 */
class SilaboController extends Controller
{
    public function index(): void
    {
        $user = $this->currentUser();
        $docModel = new DocumentoAcademicoModel();
        $ragService = new RagService();

        $assignedUnits = $docModel->getAssignedUnitsForUser(
            (int)$user['id'],
            (string)$user['rol'],
            (int)$user['institucion_id']
        );

        $selectedDuId = isset($_GET['du_id']) ? (int)$_GET['du_id'] : (int)($assignedUnits[0]['docente_unidad_id'] ?? 0);
        $selectedDocId = isset($_GET['doc_id']) ? (int)$_GET['doc_id'] : 0;

        // Verificar que la unidad seleccionada pertenezca a las unidades autorizadas del docente (HU-08 RN-03)
        if ($selectedDuId > 0 && !$docModel->verifyOwnership($selectedDuId, (int)$user['id'], (string)$user['rol'], (int)$user['institucion_id'])) {
            $this->setFlash('error', 'Acceso restringido (RN-03): Solo puede gestionar sílabos de sus Unidades Didácticas asignadas.');
            $selectedDuId = (int)($assignedUnits[0]['docente_unidad_id'] ?? 0);
        }

        $unitContext = $selectedDuId > 0 ? $ragService->getStrictContext($selectedDuId) : null;
        $currentDoc = null;

        if ($selectedDocId > 0) {
            $candidate = $docModel->findById($selectedDocId);
            if ($candidate && (int)$candidate['docente_unidad_id'] === $selectedDuId && $candidate['tipo'] === 'Silabo') {
                $currentDoc = $candidate;
            }
        }
        if (!$currentDoc && $selectedDuId > 0) {
            $currentDoc = $docModel->getLatestByDocenteUnidad($selectedDuId, 'Silabo');
        }

        // Si el documento semilla no tiene aún la estructura completa de 18 semanas, hidratarla con el contexto oficial
        $silaboData = [];
        $validation = null;
        if ($currentDoc && $unitContext) {
            $silaboData = $currentDoc['contenido_decoded'];
            if (empty($silaboData['programacion_semanal']) || empty($silaboData['indicadores'])) {
                $hydrated = $ragService->generateSilabo($selectedDuId, false)['contenido'];
                $silaboData = array_merge($hydrated, $silaboData);
                if (empty($silaboData['programacion_semanal'])) {
                    $silaboData['programacion_semanal'] = $hydrated['programacion_semanal'];
                }
                if (empty($silaboData['indicadores'])) {
                    $silaboData['indicadores'] = $hydrated['indicadores'];
                }
            }
            $validation = GuardrailParser::validateSilabo($silaboData, $unitContext, $unitContext['indicadores_oficiales']);
        }

        $history = $selectedDuId > 0 ? $docModel->getVersionHistory($selectedDuId, 'Silabo') : [];

        $this->render('docente/silabo', [
            'title'          => 'Sílabo Asistido por IA (HU-08) — SOCI',
            'activeMenu'     => 'silabo',
            'assignedUnits'  => $assignedUnits,
            'selectedDuId'   => $selectedDuId,
            'unitContext'    => $unitContext,
            'currentDoc'     => $currentDoc,
            'silaboData'     => $silaboData,
            'validation'     => $validation,
            'history'        => $history,
        ]);
    }

    /**
     * Ejecuta el motor RAG + Guardrail Antialucinación para generar un nuevo borrador de Sílabo (HU-08 Escenarios 1 y 3)
     */
    public function generate(): void
    {
        $user = $this->currentUser();
        $docModel = new DocumentoAcademicoModel();
        $ragService = new RagService();

        $duId = (int)($_POST['docente_unidad_id'] ?? 0);
        $simulateHallucination = !empty($_POST['simulate_hallucination']);

        if ($duId <= 0 || !$docModel->verifyOwnership($duId, (int)$user['id'], (string)$user['rol'], (int)$user['institucion_id'])) {
            $this->setFlash('error', 'Restricción de Perfil (RN-03): No tiene autorización sobre la Unidad Didáctica seleccionada.');
            $this->redirect('/docente/silabo');
        }

        try {
            $result = $ragService->generateSilabo($duId, $simulateHallucination);
            $context = $ragService->getStrictContext($duId);
            $firstIndId = (int)($context['indicadores_oficiales'][0]['id'] ?? 1);

            $newDocId = $docModel->create([
                'docente_unidad_id'    => $duId,
                'documento_padre_id'   => null,
                'indicador_id'         => $firstIndId,
                'tipo'                 => 'Silabo',
                'subtipo_instrumento'  => 'No_Aplica',
                'latencia_ia_segundos' => $result['latencia'],
                'contenido_json'       => $result['contenido'],
                'estado'               => 'Borrador',
            ]);

            if ($simulateHallucination) {
                AuditLogger::log(
                    (int)$user['id'],
                    'Filtro Antialucinación activado',
                    'Reintentando prompt por alucinación detectada. Sílabo regenerado con datos estrictos MySQL CNOF.',
                    'IA-RAG'
                );
                $this->setFlash('warning', 'Guardrail IA: Se bloqueó un indicador alucinado ("Reintentando prompt por alucinación detectada.") y se regeneró el sílabo con 100% fidelidad CNOF.');
            } else {
                AuditLogger::log(
                    (int)$user['id'],
                    'Generó sílabo con IA',
                    "Unidad: {$context['unidad_nombre']} (Latencia: {$result['latencia']} s)",
                    'IA-RAG'
                );
                $this->setFlash('success', "Generación Exitosa ({$result['latencia']} s): Propuesta de Sílabo IESTP estructurada y validada por el Guardrail.");
            }

            $this->redirect('/docente/silabo?du_id=' . $duId . '&doc_id=' . $newDocId);
        } catch (\Throwable $e) {
            $this->setFlash('error', 'Error al generar el sílabo: ' . $e->getMessage());
            $this->redirect('/docente/silabo?du_id=' . $duId);
        }
    }

    /**
     * Guarda la edición manual del docente aplicando validación de inmutabilidad CNOF (RN-01) y cuadre de horas/créditos (RN-04)
     */
    public function save(): void
    {
        $user = $this->currentUser();
        $docModel = new DocumentoAcademicoModel();
        $ragService = new RagService();

        $docId = (int)($_POST['documento_id'] ?? 0);
        $duId = (int)($_POST['docente_unidad_id'] ?? 0);
        $accion = (string)($_POST['accion'] ?? 'guardar'); // 'guardar' o 'aprobar'

        if ($docId <= 0 || $duId <= 0 || !$docModel->verifyOwnership($duId, (int)$user['id'], (string)$user['rol'], (int)$user['institucion_id'])) {
            $this->setFlash('error', 'No tiene autorización para editar este sílabo.');
            $this->redirect('/docente/silabo');
        }

        $doc = $docModel->findById($docId);
        $context = $ragService->getStrictContext($duId);
        if (!$doc || !$context) {
            $this->setFlash('error', 'El documento o contexto CNOF solicitado no existe.');
            $this->redirect('/docente/silabo');
        }

        // HU-11 RN-01: Protección de Solo Lectura para Semestres Cerrados
        if ((int)($doc['semestre_cerrado'] ?? 0) === 1) {
            $this->setFlash('error', 'Inmutabilidad de Semestre Cerrado (HU-11 RN-01): Este sílabo pertenece a un semestre concluido y es estrictamente de solo lectura.');
            $this->redirect('/docente/silabo?du_id=' . $duId . '&doc_id=' . $docId);
        }

        $currentContent = $doc['contenido_decoded'];
        if (empty($currentContent['programacion_semanal'])) {
            $currentContent = array_merge($ragService->generateSilabo($duId, false)['contenido'], $currentContent);
        }

        // Actualizar campos editables por el docente (HU-08 Escenario 2)
        $currentContent['sumilla'] = trim((string)($_POST['sumilla'] ?? $currentContent['sumilla'] ?? ''));
        $currentContent['capacidad'] = trim((string)($_POST['capacidad'] ?? $currentContent['capacidad'] ?? ''));
        $currentContent['metodologia'] = trim((string)($_POST['metodologia'] ?? $currentContent['metodologia'] ?? ''));

        if (!empty($_POST['competencias_transversales'])) {
            $comps = array_values(array_filter(array_map('trim', explode(',', (string)$_POST['competencias_transversales']))));
            if (!empty($comps)) {
                $currentContent['competencias_transversales'] = $comps;
            }
        }

        // Actualizar Matriz de Evaluación (EP, ET, EF, PC)
        $ep = isset($_POST['eval_ep']) ? (int)$_POST['eval_ep'] : (int)($currentContent['evaluacion']['EP'] ?? 30);
        $et = isset($_POST['eval_et']) ? (int)$_POST['eval_et'] : (int)($currentContent['evaluacion']['ET'] ?? 30);
        $ef = isset($_POST['eval_ef']) ? (int)$_POST['eval_ef'] : (int)($currentContent['evaluacion']['EF'] ?? 30);
        $pc = isset($_POST['eval_pc']) ? (int)$_POST['eval_pc'] : (int)($currentContent['evaluacion']['PC'] ?? 10);
        $currentContent['evaluacion'] = [
            'EP'          => $ep,
            'ET'          => $et,
            'EF'          => $ef,
            'PC'          => $pc,
            'formula'     => sprintf('PF = %.2f(EP) + %.2f(ET) + %.2f(EF) + %.2f(PC)', $ep / 100, $et / 100, $ef / 100, $pc / 100),
            'nota_minima' => 13,
            'descripcion' => 'Evaluación por competencias en escala vigesimal (0 a 20). Nota mínima aprobatoria: 13 puntos.'
        ];

        // Actualizar programación semanal u horas programadas si fueron modificadas en el formulario
        $horasTeoProg = isset($_POST['horas_teoricas_programadas'])
            ? (int)$_POST['horas_teoricas_programadas']
            : (int)$context['horas_teoricas'];
        $horasPracProg = isset($_POST['horas_practicas_programadas'])
            ? (int)$_POST['horas_practicas_programadas']
            : (int)$context['horas_practicas'];

        $currentContent['horas_teoricas_programadas'] = $horasTeoProg;
        $currentContent['horas_practicas_programadas'] = $horasPracProg;

        // Sincronizar distribución en las 16 semanas lectivas según las horas programadas ingresadas
        $baseTeo = intdiv($horasTeoProg, 16);
        $remTeo = $horasTeoProg % 16;
        $basePrac = intdiv($horasPracProg, 16);
        $remPrac = $horasPracProg % 16;

        if (!empty($currentContent['programacion_semanal']) && is_array($currentContent['programacion_semanal'])) {
            foreach ($currentContent['programacion_semanal'] as $idx => &$sem) {
                $w = (int)($sem['semana'] ?? ($idx + 1));
                if ($w >= 1 && $w <= 16) {
                    $sem['horas_teoricas'] = $baseTeo + ($w <= $remTeo ? 1 : 0);
                    $sem['horas_practicas'] = $basePrac + ($w <= $remPrac ? 1 : 0);
                    $sem['horas_semana'] = $sem['horas_teoricas'] + $sem['horas_practicas'];
                }
                if (isset($_POST['semana_contenido'][$w])) {
                    $sem['contenido'] = trim((string)$_POST['semana_contenido'][$w]);
                }
                if (isset($_POST['semana_actividad'][$w])) {
                    $sem['actividad'] = trim((string)$_POST['semana_actividad'][$w]);
                }
            }
            unset($sem);
        }

        // Forzar inmutabilidad del CNOF (HU-08 RN-01)
        $currentContent['unidad_competencia'] = $context['unidad_competencia'];
        $currentContent['creditos_oficiales'] = (int)$context['creditos'];
        $currentContent['horas_oficiales'] = (int)$context['horas'];

        // Ejecutar GuardrailParser (HU-08 RN-04)
        $validation = GuardrailParser::validateSilabo($currentContent, $context, $context['indicadores_oficiales']);
        if (!$validation['valid']) {
            $this->setFlash('error', implode(' ', $validation['errors']));
            $this->redirect('/docente/silabo?du_id=' . $duId . '&doc_id=' . $docId);
        }

        $nuevoEstado = ($accion === 'aprobar') ? 'Aprobado' : $doc['estado'];
        $docModel->updateContent($docId, $currentContent, $nuevoEstado);

        AuditLogger::log(
            (int)$user['id'],
            $accion === 'aprobar' ? 'Aprobó sílabo institucional' : 'Editó sílabo manualmente',
            "Documento {$doc['codigo_documento']} — Unidad: {$context['unidad_nombre']} ({$nuevoEstado})",
            'Académico'
        );

        $msg = $accion === 'aprobar'
            ? "Sílabo {$doc['codigo_documento']} validado y APROBADO exitosamente. Ya puede generar Sesiones de Aprendizaje (HU-09)."
            : "Cambios guardados exitosamente en el Sílabo {$doc['codigo_documento']} cumpliendo la validación de créditos y horas CNOF.";

        $this->setFlash('success', $msg);
        $this->redirect('/docente/silabo?du_id=' . $duId . '&doc_id=' . $docId);
    }

    /**
     * Restaura una versión anterior del Sílabo como versión activa
     */
    public function restore(): void
    {
        $user = $this->currentUser();
        $docModel = new DocumentoAcademicoModel();

        $docId = (int)($_POST['documento_id'] ?? 0);
        $duId = (int)($_POST['docente_unidad_id'] ?? 0);

        $doc = $docModel->findById($docId);
        if (!$doc || (int)$doc['docente_unidad_id'] !== $duId || !$docModel->verifyOwnership($duId, (int)$user['id'], (string)$user['rol'], (int)$user['institucion_id'])) {
            $this->setFlash('error', 'No se pudo restaurar la versión seleccionada.');
            $this->redirect('/docente/silabo');
        }

        AuditLogger::log(
            (int)$user['id'],
            'Restauró versión de sílabo',
            "Versión {$doc['version']} ({$doc['codigo_documento']})",
            'Académico'
        );

        $this->setFlash('success', "Versión {$doc['version']} ({$doc['codigo_documento']}) cargada en el área de trabajo.");
        $this->redirect('/docente/silabo?du_id=' . $duId . '&doc_id=' . $docId);
    }

    /**
     * Exporta el Sílabo en formato institucional Word (.doc compatible con MS Word) o Vista Imprimible PDF (HU-08 Escenario 4)
     */
    public function export(): void
    {
        $user = $this->currentUser();
        $docModel = new DocumentoAcademicoModel();
        $ragService = new RagService();

        $docId = (int)($_GET['doc_id'] ?? 0);
        $format = strtolower((string)($_GET['format'] ?? 'pdf'));

        $doc = $docModel->findById($docId);
        if (!$doc || !$docModel->verifyOwnership((int)$doc['docente_unidad_id'], (int)$user['id'], (string)$user['rol'], (int)$user['institucion_id'])) {
            $this->setFlash('error', 'No tiene permiso para exportar este documento.');
            $this->redirect('/docente/silabo');
        }

        $context = $ragService->getStrictContext((int)$doc['docente_unidad_id']);
        $silaboData = $doc['contenido_decoded'];
        if (empty($silaboData['programacion_semanal']) && $context) {
            $silaboData = array_merge($ragService->generateSilabo((int)$doc['docente_unidad_id'], false)['contenido'], $silaboData);
        }

        AuditLogger::log(
            (int)$user['id'],
            'Exportó sílabo institucional',
            "Formato: " . strtoupper($format) . " — Código: {$doc['codigo_documento']}",
            'Reportes'
        );

        if ($format === 'word') {
            $filename = 'Silabo_' . preg_replace('/[^A-Za-z0-9_-]/', '_', $doc['codigo_documento']) . '.doc';
            header('Content-Type: application/msword; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
        }

        require APP_PATH . '/views/docente/silabo_export.php';
    }
}
