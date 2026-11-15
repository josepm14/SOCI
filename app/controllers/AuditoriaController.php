<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\AuditLogger;
use App\Core\Controller;
use App\Models\AuditoriaModel;
use App\Models\UsuarioModel;

class AuditoriaController extends Controller
{
    private AuditoriaModel $auditoriaModel;
    private UsuarioModel $usuarioModel;

    public function __construct()
    {
        $this->auditoriaModel = new AuditoriaModel();
        $this->usuarioModel = new UsuarioModel();
    }

    /**
     * Renderiza el Módulo de Auditoría (Sección 14.2 / HU-02)
     * Paginación obligatoria de máx. 15 registros por vista (Design System 5.5)
     */
    public function index(): void
    {
        $filters = [
            'fecha_inicio' => trim((string)($_GET['fecha_inicio'] ?? '')),
            'fecha_fin'    => trim((string)($_GET['fecha_fin'] ?? '')),
            'usuario_id'   => trim((string)($_GET['usuario_id'] ?? '')),
            'accion'       => trim((string)($_GET['accion'] ?? ''))
        ];

        $page = max(1, (int)($_GET['page'] ?? 1));
        $pagination = $this->auditoriaModel->getLogsPaginated($filters, $page, ITEMS_PER_PAGE);

        $this->view('admin/auditoria', [
            'title'      => 'Módulo de Auditoría — SOCI',
            'activeMenu' => 'auditoria',
            'user'       => $_SESSION['user'],
            'filters'    => $filters,
            'logs'       => $pagination['data'],
            'pagination' => $pagination,
            'usuarios'   => $this->usuarioModel->getAllForFilter(),
            'acciones'   => $this->auditoriaModel->getDistinctActions(),
            'flash'      => $this->getFlash()
        ]);
    }

    /**
     * Exporta la bitácora de auditoría en formato CSV o Reporte Imprimible PDF (HU-02 Escenario 3)
     */
    public function export(): void
    {
        $format = strtolower((string)($_GET['format'] ?? 'csv'));
        $filters = [
            'fecha_inicio' => trim((string)($_GET['fecha_inicio'] ?? '')),
            'fecha_fin'    => trim((string)($_GET['fecha_fin'] ?? '')),
            'usuario_id'   => trim((string)($_GET['usuario_id'] ?? '')),
            'accion'       => trim((string)($_GET['accion'] ?? ''))
        ];

        $rows = $this->auditoriaModel->getAllForExport($filters);

        AuditLogger::log(
            (int)$_SESSION['user']['id'],
            'Auditoría',
            'Exportó bitácora',
            'Exportación de bitácora en formato ' . strtoupper($format) . ' (' . count($rows) . ' registros)'
        );

        if ($format === 'pdf') {
            $this->view('admin/auditoria_print', [
                'title'   => 'Reporte Oficial de Auditoría — SOCI',
                'rows'    => $rows,
                'filters' => $filters,
                'user'    => $_SESSION['user']
            ], null);
            return;
        }

        // Exportación CSV con BOM UTF-8 para compatibilidad directa con Microsoft Excel
        $filename = 'bitacora_auditoria_soci_' . date('Ymd_His') . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM

        fputcsv($out, ['ID', 'Fecha y Hora', 'Usuario (Correo)', 'Nombre Completo', 'Rol', 'Dirección IP', 'Acción', 'Detalle', 'Módulo'], ';');

        foreach ($rows as $r) {
            fputcsv($out, [
                $r['id'],
                date('d/m/Y H:i:s', strtotime($r['timestamp'])),
                $r['usuario_email'],
                $r['usuario_nombre'],
                $r['nombre_rol'],
                $r['ip_address'],
                $r['accion'],
                $r['detalle'],
                $r['modulo']
            ], ';');
        }

        fclose($out);
        exit;
    }
}
