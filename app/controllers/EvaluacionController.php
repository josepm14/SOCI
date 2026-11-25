<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\AuditLogger;
use App\Core\Controller;
use App\Models\DocumentoAcademicoModel;
use App\Services\GuardrailParser;
use App\Services\RagService;

/**
 * Controlador de Generación Asistida de Instrumentos de Evaluación: Listas de Cotejo y Rúbricas Analíticas (HU-10 / Mockup 14.9)
 */
class EvaluacionController extends Controller
{
    public function index(): void
    {
        $user = $this->currentUser();
        $docModel = new DocumentoAcademicoModel();
        $ragService = new RagService();

        $availableSessions = $docModel->getAvailableSessionsForUser(
            (int)$user['id'],
            (string)$user['rol'],
            (int)$user['institucion_id']
        );

        $selectedSesionId = isset($_GET['sesion_id']) ? (int)$_GET['sesion_id'] : (int)($availableSessions[0]['sesion_id'] ?? 0);
        $selectedDocId = isset($_GET['doc_id']) ? (int)$_GET['doc_id'] : 0;

        $selectedSession = null;
        foreach ($availableSessions as $ses) {
            if ((int)$ses['sesion_id'] === $selectedSesionId) {
                $selectedSession = $ses;
                break;
            }
        }
        if (!$selectedSession && !empty($availableSessions)) {
            $selectedSession = $availableSessions[0];
            $selectedSesionId = (int)$selectedSession['sesion_id'];
        }

        $duId = (int)($selectedSession['docente_unidad_id'] ?? 0);
        $unitContext = $duId > 0 ? $ragService->getStrictContext($duId) : null;

        $currentDoc = null;
        if ($selectedDocId > 0) {
            $candidate = $docModel->findById($selectedDocId);
            if ($candidate && $candidate['tipo'] === 'Rubrica') {
                $currentDoc = $candidate;
                $duId = (int)$candidate['docente_unidad_id'];
                $unitContext = $ragService->getStrictContext($duId);
            }
        }
        if (!$currentDoc && $duId > 0) {
            $currentDoc = $docModel->getLatestByDocenteUnidad($duId, 'Rubrica');
        }

        $instrumentoData = [];
        $validation = null;
        if ($currentDoc && $unitContext) {
            $instrumentoData = $currentDoc['contenido_decoded'];

            // Hidratar campos si proviene del registro semilla compacto (IE-2025-11-001)
            if (empty($instrumentoData['nomina_estudiantes'])) {
                $sesionRef = $selectedSession ? $docModel->findById((int)$selectedSession['sesion_id']) : $currentDoc;
                $hydrated = $ragService->generateInstrumento($unitContext, $sesionRef ?: $currentDoc, (string)$currentDoc['subtipo_instrumento'], false)['contenido'];
                $instrumentoData['nomina_estudiantes'] = $hydrated['nomina_estudiantes'];
                $instrumentoData['subtipo_instrumento'] = $currentDoc['subtipo_instrumento'] !== 'No_Aplica' ? $currentDoc['subtipo_instrumento'] : 'Lista_Cotejo';
                foreach ($instrumentoData['criterios'] as $i => &$c) {
                    if (empty($c['codigo'])) {
                        $c['codigo'] = 'C' . ($i + 1);
                    }
                    if (empty($c['niveles'])) {
                        $c['niveles'] = $hydrated['criterios'][$i]['niveles'] ?? [
                            'inicio'  => 'Nivel inicial de desempeño.',
                            'proceso' => 'Nivel en proceso de logro.',
                            'logrado' => 'Nivel logrado satisfactoriamente.',
                        ];
                    }
                }
                unset($c);
            }

            $validation = GuardrailParser::validateInstrumento($instrumentoData);
        }

        $history = $duId > 0 ? $docModel->getVersionHistory($duId, 'Rubrica') : [];

        $this->render('docente/evaluacion', [
            'title'             => 'Instrumentos de Evaluación Vigesimal (HU-10) — SOCI',
            'activeMenu'        => 'evaluacion',
            'availableSessions' => $availableSessions,
            'selectedSesionId'  => $selectedSesionId,
            'selectedSession'   => $selectedSession,
            'selectedDuId'      => $duId,
            'unitContext'       => $unitContext,
            'currentDoc'        => $currentDoc,
            'instrumentoData'   => $instrumentoData,
            'validation'        => $validation,
            'history'           => $history,
        ]);
    }

    /**
     * Genera un nuevo Instrumento de Evaluación (Lista_Cotejo o Rubrica_Analitica) anclado a la Sesión seleccionada (HU-10 Escenarios 1, 2 y 3)
     */
    public function generate(): void
    {
        $user = $this->currentUser();
        $docModel = new DocumentoAcademicoModel();
        $ragService = new RagService();

        $sesionId = (int)($_POST['sesion_id'] ?? 0);
        $subtipo = (string)($_POST['subtipo_instrumento'] ?? 'Lista_Cotejo');
        $incluirTransversales = !empty($_POST['incluir_transversales']);

        $sesionDoc = $docModel->findById($sesionId);
        if (!$sesionDoc || $sesionDoc['tipo'] !== 'Sesion') {
            $this->setFlash('error', 'Debe seleccionar una Sesión de Aprendizaje válida para anclar el instrumento de evaluación (HU-10 Escenario 1).');
            $this->redirect('/docente/evaluacion');
        }

        $duId = (int)$sesionDoc['docente_unidad_id'];
        if (!$docModel->verifyOwnership($duId, (int)$user['id'], (string)$user['rol'], (int)$user['institucion_id'])) {
            $this->setFlash('error', 'No tiene autorización sobre la Unidad Didáctica de esta sesión.');
            $this->redirect('/docente/evaluacion');
        }

        $context = $ragService->getStrictContext($duId);
        $result = $ragService->generateInstrumento($context, $sesionDoc, $subtipo, $incluirTransversales);

        $newDocId = $docModel->create([
            'docente_unidad_id'    => $duId,
            'documento_padre_id'   => $sesionId,
            'indicador_id'         => (int)($sesionDoc['indicador_id'] ?? 1),
            'tipo'                 => 'Rubrica',
            'subtipo_instrumento'  => $subtipo,
            'puntaje_total'        => 20,
            'latencia_ia_segundos' => $result['latencia'],
            'contenido_json'       => $result['contenido'],
            'estado'               => 'Borrador',
        ]);

        $nombreSubtipo = $subtipo === 'Rubrica_Analitica' ? 'Rúbrica Analítica' : 'Lista de Cotejo';
        AuditLogger::log(
            (int)$user['id'],
            "Generó {$nombreSubtipo} con IA",
            "Sesión origen: {$sesionDoc['codigo_documento']} — Escala vigesimal: 20 pts ({$result['latencia']} s)",
            'IA-RAG'
        );

        $this->setFlash('success', "{$nombreSubtipo} generada exitosamente ({$result['latencia']} s) totalizando 20 puntos en escala vigesimal (RN-01).");
        $this->redirect('/docente/evaluacion?sesion_id=' . $sesionId . '&doc_id=' . $newDocId);
    }

    /**
     * Guarda la edición manual de criterios y puntajes validando la sumatoria vigesimal de 20 puntos (HU-10 Escenario 4 y RN-01)
     */
    public function save(): void
    {
        $user = $this->currentUser();
        $docModel = new DocumentoAcademicoModel();

        $docId = (int)($_POST['documento_id'] ?? 0);
        $sesionId = (int)($_POST['sesion_id'] ?? 0);
        $accion = (string)($_POST['accion'] ?? 'guardar'); // 'guardar' o 'aprobar'

        $doc = $docModel->findById($docId);
        if (!$doc || $doc['tipo'] !== 'Rubrica' || !$docModel->verifyOwnership((int)$doc['docente_unidad_id'], (int)$user['id'], (string)$user['rol'], (int)$user['institucion_id'])) {
            $this->setFlash('error', 'No tiene autorización para modificar este instrumento.');
            $this->redirect('/docente/evaluacion');
        }

        // Bloquear si el semestre está cerrado (HU-11 RN-01)
        if ((int)($doc['semestre_cerrado'] ?? 0) === 1) {
            $this->setFlash('error', 'Inmutabilidad de Semestre Cerrado (HU-11 RN-01): Este documento pertenece a un semestre concluido y es de solo lectura.');
            $this->redirect('/docente/evaluacion?sesion_id=' . $sesionId . '&doc_id=' . $docId);
        }

        $content = $doc['contenido_decoded'];
        $subtipo = (string)($_POST['subtipo_instrumento'] ?? $doc['subtipo_instrumento'] ?? 'Lista_Cotejo');
        $content['subtipo_instrumento'] = $subtipo;
        $content['tipo_instrumento'] = $subtipo === 'Rubrica_Analitica' ? 'Rúbrica Analítica' : 'Lista de Cotejo';

        $criteriosTextos = $_POST['criterio_texto'] ?? [];
        $criteriosPuntajes = $_POST['criterio_puntaje'] ?? [];
        $nivelInicio = $_POST['nivel_inicio'] ?? [];
        $nivelProceso = $_POST['nivel_proceso'] ?? [];
        $nivelLogrado = $_POST['nivel_logrado'] ?? [];

        $nuevosCriterios = [];
        $sumaTotal = 0;
        foreach ($criteriosTextos as $idx => $texto) {
            $pts = (int)($criteriosPuntajes[$idx] ?? 0);
            $sumaTotal += $pts;
            $nuevosCriterios[] = [
                'codigo'         => 'C' . ($idx + 1),
                'criterio'       => trim((string)$texto),
                'puntaje_maximo' => $pts,
                'niveles'        => [
                    'inicio'  => trim((string)($nivelInicio[$idx] ?? $content['criterios'][$idx]['niveles']['inicio'] ?? 'En inicio')),
                    'proceso' => trim((string)($nivelProceso[$idx] ?? $content['criterios'][$idx]['niveles']['proceso'] ?? 'En proceso')),
                    'logrado' => trim((string)($nivelLogrado[$idx] ?? $content['criterios'][$idx]['niveles']['logrado'] ?? 'Logrado')),
                ],
            ];
        }

        if (!empty($nuevosCriterios)) {
            $content['criterios'] = $nuevosCriterios;
            $content['puntaje_total'] = $sumaTotal;
        }

        // Ejecutar GuardrailParser para validar Sistema Vigesimal Obligatorio (20 puntos — HU-10 Escenario 4 y RN-01)
        $validation = GuardrailParser::validateInstrumento($content);
        if (!$validation['valid']) {
            $this->setFlash('error', implode(' ', $validation['errors']));
            $this->redirect('/docente/evaluacion?sesion_id=' . $sesionId . '&doc_id=' . $docId);
        }

        $nuevoEstado = ($accion === 'aprobar') ? 'Aprobado' : $doc['estado'];
        $docModel->updateInstrumento($docId, $content, $subtipo, $validation['total_puntaje'], $nuevoEstado);

        AuditLogger::log(
            (int)$user['id'],
            $accion === 'aprobar' ? 'Aprobó instrumento de evaluación' : 'Editó instrumento de evaluación',
            "Documento {$doc['codigo_documento']} — Total validado: 20 pts ({$nuevoEstado})",
            'Académico'
        );

        $msg = $accion === 'aprobar'
            ? "Instrumento {$doc['codigo_documento']} validado (20 pts) y APROBADO exitosamente."
            : "Cambios guardados en el instrumento {$doc['codigo_documento']} cumpliendo la escala vigesimal de 20 puntos.";

        $this->setFlash('success', $msg);
        $this->redirect('/docente/evaluacion?sesion_id=' . $sesionId . '&doc_id=' . $docId);
    }

    /**
     * Exporta el Instrumento de Evaluación en formato PDF (impresión y firma) o Excel / CSV (registro digital de notas — HU-10 RN-03)
     */
    public function export(): void
    {
        $user = $this->currentUser();
        $docModel = new DocumentoAcademicoModel();
        $ragService = new RagService();

        $docId = (int)($_GET['doc_id'] ?? 0);
        $format = strtolower((string)($_GET['format'] ?? 'pdf')); // 'pdf' o 'csv'

        $doc = $docModel->findById($docId);
        if (!$doc || $doc['tipo'] !== 'Rubrica' || !$docModel->verifyOwnership((int)$doc['docente_unidad_id'], (int)$user['id'], (string)$user['rol'], (int)$user['institucion_id'])) {
            $this->setFlash('error', 'No tiene permiso para exportar este instrumento.');
            $this->redirect('/docente/evaluacion');
        }

        $unitContext = $ragService->getStrictContext((int)$doc['docente_unidad_id']);
        $instrumentoData = $doc['contenido_decoded'];
        if (empty($instrumentoData['nomina_estudiantes']) && $unitContext) {
            $hydrated = $ragService->generateInstrumento($unitContext, $doc, (string)$doc['subtipo_instrumento'], false)['contenido'];
            $instrumentoData['nomina_estudiantes'] = $hydrated['nomina_estudiantes'];
        }

        AuditLogger::log(
            (int)$user['id'],
            'Exportó instrumento de evaluación',
            "Formato: " . strtoupper($format) . " — Código: {$doc['codigo_documento']} (20 pts)",
            'Reportes'
        );

        if ($format === 'csv' || $format === 'excel') {
            $filename = 'Matriz_Evaluacion_' . preg_replace('/[^A-Za-z0-9_-]/', '_', $doc['codigo_documento']) . '.csv';
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '"');

            $out = fopen('php://output', 'w');
            // BOM UTF-8 para apertura directa en Microsoft Excel con tildes y eñes
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [$doc['institucion_nombre'] ?? 'IESTP Todas las Artes', 'INSTRUMENTO DE EVALUACIÓN VIGESIMAL (20 PTS)'], ';');
            fputcsv($out, ['Código:', $doc['codigo_documento'], 'Tipo:', $instrumentoData['tipo_instrumento'] ?? 'Lista de Cotejo', 'Estado:', $doc['estado']], ';');
            fputcsv($out, ['Programa:', $doc['nombre_programa'], 'Unidad Didáctica:', $doc['unidad_nombre'], 'Semestre:', $doc['semestre']], ';');
            fputcsv($out, ['Docente:', $doc['docente_nombre'], 'Indicador CNOF:', $instrumentoData['indicador_logro'] ?? ''], ';');
            fputcsv($out, [], ';');

            // Cabecera de la Matriz con columnas dinámicas de criterios + Puntaje Total (HU-10 Escenario 3)
            $headers = ['N°', 'Nombres y Apellidos del Estudiante'];
            foreach (($instrumentoData['criterios'] ?? []) as $idx => $c) {
                $code = $c['codigo'] ?? ('C' . ($idx + 1));
                $headers[] = "{$code}: {$c['criterio']} (Máx: {$c['puntaje_maximo']} pts)";
            }
            $headers[] = 'Puntaje Total (20 pts)';
            $headers[] = 'Condición (Aprobado >= 13)';
            fputcsv($out, $headers, ';');

            // Filas numeradas de la nómina de estudiantes
            foreach (($instrumentoData['nomina_estudiantes'] ?? []) as $est) {
                $row = [$est['nro'], $est['apellidos_nombres']];
                foreach (($instrumentoData['criterios'] ?? []) as $_) {
                    $row[] = ''; // Celda lista para registro digital de nota por el docente
                }
                $row[] = '';
                $row[] = '';
                fputcsv($out, $row, ';');
            }

            fclose($out);
            exit;
        }

        require APP_PATH . '/views/docente/evaluacion_export.php';
    }
}
