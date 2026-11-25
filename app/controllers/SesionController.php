<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\AuditLogger;
use App\Core\Controller;
use App\Models\DocumentoAcademicoModel;
use App\Services\GuardrailParser;
use App\Services\RagService;

/**
 * Controlador de Generación Asistida y Edición Modular de Sesión de Aprendizaje (HU-09 / Mockup 14.8)
 */
class SesionController extends Controller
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

        if ($selectedDuId > 0 && !$docModel->verifyOwnership($selectedDuId, (int)$user['id'], (string)$user['rol'], (int)$user['institucion_id'])) {
            $this->setFlash('error', 'Acceso restringido: Solo puede gestionar sesiones de sus Unidades Didácticas asignadas.');
            $selectedDuId = (int)($assignedUnits[0]['docente_unidad_id'] ?? 0);
        }

        $unitContext = $selectedDuId > 0 ? $ragService->getStrictContext($selectedDuId) : null;
        // RN-02 (Trazabilidad Curricular): Verificar si existe un Sílabo Aprobado para esta unidad
        $approvedSilabo = $selectedDuId > 0 ? $docModel->getApprovedSilabo($selectedDuId) : null;

        $officialIndicators = $unitContext['indicadores_oficiales'] ?? [];
        $selectedIndId = isset($_GET['ind_id']) ? (int)$_GET['ind_id'] : (int)($officialIndicators[0]['id'] ?? 0);

        $currentDoc = null;
        if ($selectedDocId > 0) {
            $candidate = $docModel->findById($selectedDocId);
            if ($candidate && (int)$candidate['docente_unidad_id'] === $selectedDuId && $candidate['tipo'] === 'Sesion') {
                $currentDoc = $candidate;
                $selectedIndId = (int)($candidate['indicador_id'] ?? $selectedIndId);
            }
        }
        if (!$currentDoc && $selectedDuId > 0) {
            $currentDoc = $docModel->getLatestByDocenteUnidad($selectedDuId, 'Sesion');
            if ($currentDoc && !isset($_GET['ind_id'])) {
                $selectedIndId = (int)($currentDoc['indicador_id'] ?? $selectedIndId);
            }
        }

        $selectedIndicator = $officialIndicators[0] ?? ['id' => 1, 'codigo_indicador' => 'IL-01', 'descripcion' => $unitContext['capacidad_ud'] ?? ''];
        foreach ($officialIndicators as $ind) {
            if ((int)$ind['id'] === $selectedIndId) {
                $selectedIndicator = $ind;
                break;
            }
        }

        $sesionData = [];
        $validation = null;
        if ($currentDoc && $unitContext) {
            $sesionData = $currentDoc['contenido_decoded'];
            $duracionEsperada = (int)($currentDoc['duracion_minutos'] ?? $sesionData['duracion_minutos'] ?? 180);

            // Hidratar campos si proviene del registro semilla compacto
            if (empty($sesionData['evaluacion_aprendizaje'])) {
                $sesionData['evaluacion_aprendizaje'] = [
                    'criterio'    => $sesionData['indicador_logro'] ?? $selectedIndicator['descripcion'],
                    'tecnica'     => 'Observación sistemática y valoración de desempeño práctico',
                    'instrumento' => 'Lista de Cotejo / Rúbrica Analítica',
                    'puntaje'     => 20,
                ];
            }
            if (empty($sesionData['codigo_indicador'])) {
                $sesionData['codigo_indicador'] = $selectedIndicator['codigo_indicador'] ?? 'IL-01';
            }

            $validation = GuardrailParser::validateSesion($sesionData, $duracionEsperada, $selectedIndicator);
        }

        $history = $selectedDuId > 0 ? $docModel->getVersionHistory($selectedDuId, 'Sesion') : [];

        $this->render('docente/sesion', [
            'title'              => 'Sesión de Aprendizaje con IA (HU-09) — SOCI',
            'activeMenu'         => 'sesion',
            'assignedUnits'      => $assignedUnits,
            'selectedDuId'       => $selectedDuId,
            'unitContext'        => $unitContext,
            'approvedSilabo'     => $approvedSilabo,
            'officialIndicators' => $officialIndicators,
            'selectedIndId'      => $selectedIndId,
            'selectedIndicator'  => $selectedIndicator,
            'currentDoc'         => $currentDoc,
            'sesionData'         => $sesionData,
            'validation'         => $validation,
            'history'            => $history,
        ]);
    }

    /**
     * Genera el borrador completo de la Sesión de Aprendizaje verificando previamente HU-09 RN-02 (Sílabo Aprobado)
     */
    public function generate(): void
    {
        $user = $this->currentUser();
        $docModel = new DocumentoAcademicoModel();
        $ragService = new RagService();

        $duId = (int)($_POST['docente_unidad_id'] ?? 0);
        $indId = (int)($_POST['indicador_id'] ?? 0);
        $duracionMinutos = max(60, (int)($_POST['duracion_minutos'] ?? 180));
        $numeroSesion = max(1, (int)($_POST['numero_sesion'] ?? 1));
        $temaSesion = trim((string)($_POST['tema_sesion'] ?? ''));

        if ($duId <= 0 || !$docModel->verifyOwnership($duId, (int)$user['id'], (string)$user['rol'], (int)$user['institucion_id'])) {
            $this->setFlash('error', 'No tiene autorización sobre la Unidad Didáctica seleccionada.');
            $this->redirect('/docente/sesion');
        }

        // Validación estricta de HU-09 RN-02 (Trazabilidad Curricular: Requiere Sílabo Aprobado)
        $approvedSilabo = $docModel->getApprovedSilabo($duId);
        if (!$approvedSilabo) {
            $this->setFlash('error', 'Trazabilidad Curricular (RN-02): No se puede generar una Sesión de Aprendizaje si previamente no existe un Sílabo Aprobado (HU-08) para esta unidad didáctica.');
            $this->redirect('/docente/sesion?du_id=' . $duId);
        }

        $context = $ragService->getStrictContext($duId);
        $selectedIndicator = $context['indicadores_oficiales'][0] ?? null;
        foreach (($context['indicadores_oficiales'] ?? []) as $ind) {
            if ((int)$ind['id'] === $indId) {
                $selectedIndicator = $ind;
                break;
            }
        }

        if (!$selectedIndicator) {
            $this->setFlash('error', 'No se encontró el Indicador de Logro oficial del Sílabo.');
            $this->redirect('/docente/sesion?du_id=' . $duId);
        }

        $result = $ragService->generateSesion($context, $selectedIndicator, $duracionMinutos, $numeroSesion, $temaSesion);

        $newDocId = $docModel->create([
            'docente_unidad_id'    => $duId,
            'documento_padre_id'   => (int)$approvedSilabo['id'],
            'indicador_id'         => (int)$selectedIndicator['id'],
            'tipo'                 => 'Sesion',
            'subtipo_instrumento'  => 'No_Aplica',
            'duracion_minutos'     => $duracionMinutos,
            'puntaje_total'        => 20,
            'latencia_ia_segundos' => $result['latencia'],
            'contenido_json'       => $result['contenido'],
            'estado'               => 'Borrador',
        ]);

        AuditLogger::log(
            (int)$user['id'],
            'Generó sesión de aprendizaje con IA',
            "Unidad: {$context['unidad_nombre']} — Indicador {$selectedIndicator['codigo_indicador']} ({$duracionMinutos} min, {$result['latencia']} s)",
            'IA-RAG'
        );

        $this->setFlash('success', "Sesión generada exitosamente ({$result['latencia']} s) heredando el Indicador {$selectedIndicator['codigo_indicador']} del Sílabo Aprobado {$approvedSilabo['codigo_documento']}.");
        $this->redirect('/docente/sesion?du_id=' . $duId . '&doc_id=' . $newDocId);
    }

    /**
     * Regeneración Modular IA de un solo bloque de la sesión (HU-09 Escenario 2 y RN-03: 5 - 8 seg)
     * Soporta petición AJAX JSON o envío de formulario tradicional.
     */
    public function regenerateBlock(): void
    {
        $user = $this->currentUser();
        $docModel = new DocumentoAcademicoModel();
        $ragService = new RagService();

        $docId = (int)($_POST['documento_id'] ?? 0);
        $duId = (int)($_POST['docente_unidad_id'] ?? 0);
        $momento = trim((string)($_POST['momento'] ?? 'inicio'));
        $subbloque = trim((string)($_POST['subbloque'] ?? 'conflicto_cognitivo'));
        $instruccion = trim((string)($_POST['instruccion_docente'] ?? ''));
        $isAjax = !empty($_POST['ajax']) || (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest');

        $doc = $docModel->findById($docId);
        if (!$doc || (int)$doc['docente_unidad_id'] !== $duId || !$docModel->verifyOwnership($duId, (int)$user['id'], (string)$user['rol'], (int)$user['institucion_id'])) {
            if ($isAjax) {
                $this->json(['ok' => false, 'error' => 'No autorizado para regenerar este bloque.'], 403);
            }
            $this->setFlash('error', 'No autorizado para regenerar este bloque.');
            $this->redirect('/docente/sesion');
        }

        $result = $ragService->regenerateSesionBlock($doc['contenido_decoded'], $momento, $subbloque, $instruccion);
        $docModel->updateContent($docId, $result['contenido']);

        AuditLogger::log(
            (int)$user['id'],
            'Regeneró bloque modular de sesión con IA',
            "Bloque: {$momento}.{$subbloque} en {$doc['codigo_documento']} (Latencia: {$result['latencia']} s)",
            'IA-RAG'
        );

        if ($isAjax) {
            $this->json([
                'ok'          => true,
                'momento'     => $momento,
                'subbloque'   => $subbloque,
                'nuevo_texto' => $result['nuevo_texto'],
                'latencia'    => $result['latencia'],
                'message'     => "Bloque '{$subbloque}' regenerado con IA en {$result['latencia']} s (RN-03)."
            ]);
        }

        $this->setFlash('success', "Bloque '{$subbloque}' regenerado modularmente con IA en {$result['latencia']} s sin alterar el resto de la sesión.");
        $this->redirect('/docente/sesion?du_id=' . $duId . '&doc_id=' . $docId);
    }

    /**
     * Guarda cambios manuales o aprueba la Sesión validando la consistencia cronológica (HU-09 Escenario 3 y RN-01)
     */
    public function save(): void
    {
        $user = $this->currentUser();
        $docModel = new DocumentoAcademicoModel();
        $ragService = new RagService();

        $docId = (int)($_POST['documento_id'] ?? 0);
        $duId = (int)($_POST['docente_unidad_id'] ?? 0);
        $accion = (string)($_POST['accion'] ?? 'guardar'); // 'guardar' o 'aprobar'

        $doc = $docModel->findById($docId);
        $context = $ragService->getStrictContext($duId);
        if (!$doc || !$context || (int)$doc['docente_unidad_id'] !== $duId || !$docModel->verifyOwnership($duId, (int)$user['id'], (string)$user['rol'], (int)$user['institucion_id'])) {
            $this->setFlash('error', 'No tiene autorización para modificar esta sesión.');
            $this->redirect('/docente/sesion');
        }

        // HU-11 RN-01: Protección de Solo Lectura para Semestres Cerrados
        if ((int)($doc['semestre_cerrado'] ?? 0) === 1) {
            $this->setFlash('error', 'Inmutabilidad de Semestre Cerrado (HU-11 RN-01): Esta sesión pertenece a un semestre concluido y es estrictamente de solo lectura.');
            $this->redirect('/docente/sesion?du_id=' . $duId . '&doc_id=' . $docId);
        }

        $duracionTotal = max(60, (int)($_POST['duracion_minutos'] ?? $doc['duracion_minutos'] ?? 180));
        $content = $doc['contenido_decoded'];

        $content['duracion_minutos'] = $duracionTotal;
        $content['duracion_horas'] = round($duracionTotal / 60, 1);

        // Actualizar tiempos parciales y textos de los 3 Momentos Pedagógicos (Inicio, Desarrollo, Cierre)
        $content['momentos']['inicio'] = [
            'minutos'             => (int)($_POST['min_inicio'] ?? $content['momentos']['inicio']['minutos'] ?? 30),
            'motivacion'          => trim((string)($_POST['inicio_motivacion'] ?? $content['momentos']['inicio']['motivacion'] ?? '')),
            'saberes_previos'     => trim((string)($_POST['inicio_saberes_previos'] ?? $content['momentos']['inicio']['saberes_previos'] ?? '')),
            'conflicto_cognitivo' => trim((string)($_POST['inicio_conflicto_cognitivo'] ?? $content['momentos']['inicio']['conflicto_cognitivo'] ?? '')),
        ];

        $content['momentos']['desarrollo'] = [
            'minutos'      => (int)($_POST['min_desarrollo'] ?? $content['momentos']['desarrollo']['minutos'] ?? 120),
            'construccion' => trim((string)($_POST['desarrollo_construccion'] ?? $content['momentos']['desarrollo']['construccion'] ?? '')),
            'aplicacion'   => trim((string)($_POST['desarrollo_aplicacion'] ?? $content['momentos']['desarrollo']['aplicacion'] ?? '')),
        ];

        $content['momentos']['cierre'] = [
            'minutos'           => (int)($_POST['min_cierre'] ?? $content['momentos']['cierre']['minutos'] ?? 30),
            'reflexion'         => trim((string)($_POST['cierre_reflexion'] ?? $content['momentos']['cierre']['reflexion'] ?? '')),
            'evaluacion'        => trim((string)($_POST['cierre_evaluacion'] ?? $content['momentos']['cierre']['evaluacion'] ?? '')),
            'retroalimentacion' => trim((string)($_POST['cierre_retroalimentacion'] ?? $content['momentos']['cierre']['retroalimentacion'] ?? '')),
        ];

        // Apartado III: Evaluación de los Aprendizajes alineada al Indicador (HU-09 Escenario 4)
        $content['evaluacion_aprendizaje'] = [
            'criterio'    => trim((string)($_POST['eval_criterio'] ?? $content['indicador_logro'] ?? $doc['indicador_descripcion'] ?? '')),
            'tecnica'     => trim((string)($_POST['eval_tecnica'] ?? $content['evaluacion_aprendizaje']['tecnica'] ?? 'Observación sistemática')),
            'instrumento' => trim((string)($_POST['eval_instrumento'] ?? $content['evaluacion_aprendizaje']['instrumento'] ?? 'Lista de Cotejo / Rúbrica Analítica')),
            'puntaje'     => 20,
        ];

        // Buscar el indicador oficial asociado
        $officialInd = ['id' => (int)$doc['indicador_id'], 'descripcion' => (string)$doc['indicador_descripcion']];
        foreach (($context['indicadores_oficiales'] ?? []) as $ind) {
            if ((int)$ind['id'] === (int)$doc['indicador_id']) {
                $officialInd = $ind;
                break;
            }
        }

        // Ejecutar GuardrailParser para validar Consistencia Cronológica (HU-09 Escenario 3 y RN-01)
        $validation = GuardrailParser::validateSesion($content, $duracionTotal, $officialInd);
        if (!$validation['valid']) {
            $this->setFlash('error', implode(' ', $validation['errors']));
            $this->redirect('/docente/sesion?du_id=' . $duId . '&doc_id=' . $docId);
        }

        $nuevoEstado = ($accion === 'aprobar') ? 'Aprobado' : $doc['estado'];
        $docModel->updateContent($docId, $content, $nuevoEstado, $duracionTotal);

        AuditLogger::log(
            (int)$user['id'],
            $accion === 'aprobar' ? 'Aprobó sesión de aprendizaje' : 'Guardó cambios en sesión de aprendizaje',
            "Documento {$doc['codigo_documento']} — Duración validada: {$duracionTotal} min ({$nuevoEstado})",
            'Académico'
        );

        $msg = $accion === 'aprobar'
            ? "Sesión {$doc['codigo_documento']} APROBADA exitosamente. Marca de agua 'BORRADOR' deshabilitada para exportación oficial (RN-04)."
            : "Cambios guardados en la Sesión {$doc['codigo_documento']}. Suma cronológica validada ({$duracionTotal} min).";

        $this->setFlash('success', $msg);
        $this->redirect('/docente/sesion?du_id=' . $duId . '&doc_id=' . $docId);
    }

    /**
     * Exporta la Sesión de Aprendizaje en formato PDF o Word (.doc) cumpliendo HU-09 RN-04
     * (solo retira la marca de agua de "BORRADOR" cuando el docente aprobó la sesión).
     */
    public function export(): void
    {
        $user = $this->currentUser();
        $docModel = new DocumentoAcademicoModel();

        $docId = (int)($_GET['doc_id'] ?? 0);
        $format = strtolower((string)($_GET['format'] ?? 'pdf'));

        $doc = $docModel->findById($docId);
        if (!$doc || !$docModel->verifyOwnership((int)$doc['docente_unidad_id'], (int)$user['id'], (string)$user['rol'], (int)$user['institucion_id'])) {
            $this->setFlash('error', 'No tiene permiso para exportar esta sesión.');
            $this->redirect('/docente/sesion');
        }

        $sesionData = $doc['contenido_decoded'];

        AuditLogger::log(
            (int)$user['id'],
            'Exportó sesión de aprendizaje',
            "Formato: " . strtoupper($format) . " — Código: {$doc['codigo_documento']} (Estado: {$doc['estado']})",
            'Reportes'
        );

        if ($format === 'word') {
            $filename = 'Sesion_' . preg_replace('/[^A-Za-z0-9_-]/', '_', $doc['codigo_documento']) . '.doc';
            header('Content-Type: application/msword; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
        }

        require APP_PATH . '/views/docente/sesion_export.php';
    }
}
