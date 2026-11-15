<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\AuditLogger;
use App\Core\Controller;
use App\Models\CnofModel;
use RuntimeException;
use Throwable;

class CnofController extends Controller
{
    private CnofModel $cnofModel;

    public function __construct()
    {
        $this->cnofModel = new CnofModel();
    }

    /**
     * Vista de Carga y Consulta de Programas de Estudio CNOF (Sección 14.3 / UI-02 / HU-06)
     * Nota: Para el rol Docente la vista se presenta estrictamente en modo Solo Lectura (HU-06 Escenario 4, RN-01)
     */
    public function index(): void
    {
        $user = $_SESSION['user'];
        $rol = $user['rol'];
        $institucionId = $rol === 'Administrador' ? null : (int)$user['institucion_id'];

        $programaFiltro = (int)($_GET['programa_id'] ?? 0);
        $page = max(1, (int)($_GET['page'] ?? 1));

        $programas = $this->cnofModel->getProgramas($institucionId);
        $unidades = $this->cnofModel->getUnidadesConIndicadores($institucionId, $programaFiltro);
        $historial = $this->cnofModel->getHistorialCargasPaginated($institucionId, $page, ITEMS_PER_PAGE);

        $uploadError = $_SESSION['cnof_upload_error'] ?? null;
        unset($_SESSION['cnof_upload_error']);

        $this->view('director/cnof', [
            'title'          => 'Carga de Programas de Estudio (CNOF) — SOCI',
            'activeMenu'     => 'cnof',
            'user'           => $user,
            'isReadOnly'     => ($rol === 'Docente'),
            'programas'      => $programas,
            'unidades'       => $unidades,
            'programaFiltro' => $programaFiltro,
            'historial'      => $historial['data'],
            'pagination'     => $historial,
            'uploadError'    => $uploadError,
            'flash'          => $this->getFlash()
        ]);
    }

    /**
     * Procesa la Carga Masiva de Archivos CNOF (.csv / .json) con Validación de Esquema UI-02 (HU-06 Escenarios 1 y 2)
     */
    public function upload(): void
    {
        $user = $_SESSION['user'];
        $institucionId = (int)$user['institucion_id'];
        $usuarioId = (int)$user['id'];

        if (empty($_FILES['archivo_cnof']) || $_FILES['archivo_cnof']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['cnof_upload_error'] = 'Estructura de archivo inválida. Selecciona un archivo válido (.csv o .json).';
            $this->redirect('/director/cnof');
        }

        $file = $_FILES['archivo_cnof'];
        $originalName = basename((string)$file['name']);
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        // HU-06 RN-03: Tamaño máximo 10 MB (10 * 1024 * 1024 bytes)
        if ($file['size'] > 10 * 1024 * 1024 || $file['size'] <= 0) {
            $_SESSION['cnof_upload_error'] = 'Estructura de archivo inválida. El archivo supera el límite máximo permitido de 10 MB.';
            $this->redirect('/director/cnof');
        }

        // Validación UI-02: Extensión permitida (.csv y .json)
        if (!in_array($ext, ['csv', 'json'], true)) {
            $this->cnofModel->registrarHistorialCarga($institucionId, $usuarioId, $originalName, $ext ?: 'desconocido', 'Fallido', 'Estructura de archivo inválida');
            $_SESSION['cnof_upload_error'] = 'Estructura de archivo inválida.';
            $this->redirect('/director/cnof');
        }

        $requiredHeaders = [
            'codigo_cnof',
            'nombre_programa',
            'unidad_didactica',
            'creditos',
            'horas',
            'unidad_competencia',
            'indicador_logro'
        ];

        try {
            $rows = [];
            $rawContent = (string)file_get_contents($file['tmp_name']);
            // Eliminar UTF-8 BOM si existe
            $rawContent = preg_replace('/^\xEF\xBB\xBF/', '', $rawContent);

            if ($ext === 'json') {
                $decoded = json_decode($rawContent, true);
                if (!is_array($decoded) || empty($decoded)) {
                    throw new RuntimeException('Estructura de archivo inválida.');
                }
                // Soportar tanto array directo de filas como {"datos": [...]}
                $items = isset($decoded['datos']) && is_array($decoded['datos']) ? $decoded['datos'] : $decoded;
                if (empty($items) || !is_array($items[0])) {
                    throw new RuntimeException('Estructura de archivo inválida.');
                }

                $firstKeys = array_map('strtolower', array_keys($items[0]));
                foreach ($requiredHeaders as $req) {
                    if (!in_array($req, $firstKeys, true)) {
                        throw new RuntimeException('Estructura de archivo inválida.');
                    }
                }
                $rows = $items;
            } else {
                // Parseo de archivo CSV (detectando separador ',' o ';')
                $lines = preg_split('/\r\n|\r|\n/', trim($rawContent));
                if (!$lines || count($lines) < 2) {
                    throw new RuntimeException('Estructura de archivo inválida.');
                }

                $delimiter = substr_count($lines[0], ';') > substr_count($lines[0], ',') ? ';' : ',';
                $headers = array_map(fn($h) => strtolower(trim((string)$h)), str_getcsv($lines[0], $delimiter));

                foreach ($requiredHeaders as $req) {
                    if (!in_array($req, $headers, true)) {
                        throw new RuntimeException('Estructura de archivo inválida.');
                    }
                }

                for ($i = 1, $n = count($lines); $i < $n; $i++) {
                    if (trim($lines[$i]) === '') {
                        continue;
                    }
                    $values = str_getcsv($lines[$i], $delimiter);
                    if (count($values) < count($headers)) {
                        throw new RuntimeException('Estructura de archivo inválida.');
                    }
                    $assoc = [];
                    foreach ($headers as $idx => $colName) {
                        $assoc[$colName] = $values[$idx] ?? '';
                    }
                    $rows[] = $assoc;
                }

                if (empty($rows)) {
                    throw new RuntimeException('Estructura de archivo inválida.');
                }
            }

            $resumen = $this->cnofModel->importCnofRows($institucionId, $rows);
            $obs = "Carga exitosa ({$resumen['unidades']} U.D. / {$resumen['indicadores']} Indicadores)";
            $this->cnofModel->registrarHistorialCarga($institucionId, $usuarioId, $originalName, $ext, 'Completado', $obs);

            AuditLogger::log(
                $usuarioId,
                'CNOF',
                'Cargó programa de estudio',
                "Archivo: {$originalName} ({$obs})"
            );

            $this->setFlash('success', "Plan de estudios CNOF importado exitosamente desde \"{$originalName}\".");
        } catch (Throwable $e) {
            $this->cnofModel->registrarHistorialCarga($institucionId, $usuarioId, $originalName, $ext, 'Fallido', 'Estructura de archivo inválida');
            AuditLogger::log(
                $usuarioId,
                'CNOF',
                'Error en carga CNOF',
                "Archivo rechazado por esquema inválido: {$originalName}"
            );
            $_SESSION['cnof_upload_error'] = 'Estructura de archivo inválida.';
        }

        $this->redirect('/director/cnof');
    }

    /**
     * Registro manual individual mediante formulario estructurado (HU-06 Escenario 3)
     */
    public function saveManual(): void
    {
        $user = $_SESSION['user'];
        $institucionId = (int)$user['institucion_id'];
        $usuarioId = (int)$user['id'];

        $row = [
            'codigo_cnof'        => trim((string)($_POST['codigo_cnof'] ?? '')),
            'nombre_programa'    => trim((string)($_POST['nombre_programa'] ?? '')),
            'unidad_didactica'   => trim((string)($_POST['unidad_didactica'] ?? '')),
            'periodo_academico'  => trim((string)($_POST['periodo_academico'] ?? 'I')),
            'creditos'           => (int)($_POST['creditos'] ?? 0),
            'horas'              => (int)($_POST['horas'] ?? 0),
            'horas_teoricas'     => (int)($_POST['horas_teoricas'] ?? 0),
            'horas_practicas'    => (int)($_POST['horas_practicas'] ?? 0),
            'unidad_competencia' => trim((string)($_POST['unidad_competencia'] ?? '')),
            'capacidad'          => trim((string)($_POST['capacidad'] ?? '')),
            'codigo_indicador'   => trim((string)($_POST['codigo_indicador'] ?? 'IL-01')),
            'indicador_logro'    => trim((string)($_POST['indicador_logro'] ?? '')),
            'contenidos'         => trim((string)($_POST['contenidos'] ?? '')),
            'bibliografia'       => trim((string)($_POST['bibliografia'] ?? ''))
        ];

        try {
            $this->cnofModel->importCnofRows($institucionId, [$row]);
            $this->cnofModel->registrarHistorialCarga($institucionId, $usuarioId, 'formulario_estructurado_cnof.json', 'json', 'Completado', 'Registro estructurado manual: ' . $row['unidad_didactica']);

            AuditLogger::log(
                $usuarioId,
                'CNOF',
                'Registró unidad CNOF manual',
                "Programa: {$row['nombre_programa']} ({$row['codigo_cnof']}) - U.D.: {$row['unidad_didactica']}"
            );

            $this->setFlash('success', "Unidad Didáctica \"{$row['unidad_didactica']}\" e Indicador de Logro registrados en el catálogo oficial CNOF.");
        } catch (Throwable $e) {
            $_SESSION['cnof_upload_error'] = 'Error al registrar en el catálogo CNOF: Verifica todos los campos obligatorios.';
        }

        $this->redirect('/director/cnof');
    }

    /**
     * Descarga plantilla oficial CSV o JSON del esquema MINEDU CNOF para facilitar la carga (HU-06)
     */
    public function downloadTemplate(): void
    {
        $format = strtolower((string)($_GET['format'] ?? 'csv'));

        $sampleRows = [
            [
                'codigo_cnof'        => 'CNOF-J6201-3-004',
                'nombre_programa'    => 'Arquitectura de Plataformas y Servicios de TI',
                'unidad_didactica'   => 'Desarrollo de Aplicaciones Web',
                'periodo_academico'  => 'III',
                'creditos'           => 4,
                'horas'              => 90,
                'horas_teoricas'     => 36,
                'horas_practicas'    => 54,
                'unidad_competencia' => 'UC2: Desarrollar aplicaciones web cliente-servidor aplicando buenas prácticas de seguridad e ingeniería de software.',
                'capacidad'          => 'Implementa sistemas web dinámicos conectados a bases de datos relacionales bajo el patrón MVC.',
                'codigo_indicador'   => 'IL-01',
                'indicador_logro'    => 'Construye módulos backend en PHP 8.2 y MySQL aplicando control de acceso RBAC y sentencias preparadas.',
                'contenidos'         => 'Arquitectura MVC en PHP 8.2 | Conexión PDO y MySQL 8.0 | Seguridad OWASP y RBAC',
                'bibliografia'       => 'MINEDU (2022). Catálogo Nacional de la Oferta Formativa (CNOF). | Sommerville, I. (2019). Ingeniería de Software.'
            ]
        ];

        if ($format === 'json') {
            header('Content-Type: application/json; charset=utf-8');
            header('Content-Disposition: attachment; filename="plantilla_oficial_cnof_minedu.json"');
            echo json_encode($sampleRows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            exit;
        }

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="plantilla_oficial_cnof_minedu.csv"');
        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
        fputcsv($out, array_keys($sampleRows[0]), ';');
        foreach ($sampleRows as $r) {
            fputcsv($out, array_values($r), ';');
        }
        fclose($out);
        exit;
    }
}
