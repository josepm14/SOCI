<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\AuditLogger;
use App\Core\Controller;
use App\Services\BackupService;
use Throwable;

class BackupController extends Controller
{
    private BackupService $backupService;

    public function __construct()
    {
        $this->backupService = new BackupService();
    }

    /**
     * Muestra el Módulo de Copias de Seguridad (Backups SQL - HU-03)
     */
    public function index(): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $pagination = $this->backupService->getBackupsPaginated($page, ITEMS_PER_PAGE);

        // Calcular próxima fecha de ejecución automática (Domingo a las 02:00 AM - HU-03 RN-01)
        $nextSunday = strtotime('next sunday 02:00:00');
        if (date('w') === '0' && (int)date('H') < 2) {
            $nextSunday = strtotime('today 02:00:00');
        }

        $this->view('admin/backups', [
            'title'          => 'Copias de Seguridad (Backups SQL) — SOCI',
            'activeMenu'     => 'backups',
            'user'           => $_SESSION['user'],
            'backups'        => $pagination['data'],
            'pagination'     => $pagination,
            'nextAutoBackup' => date('d/m/Y 02:00 \A\M', $nextSunday),
            'flash'          => $this->getFlash()
        ]);
    }

    /**
     * Genera un respaldo SQL bajo demanda o simula la ejecución automática semanal (HU-03 Escenarios 1 y 3)
     */
    public function generate(): void
    {
        $tipo = ($_POST['tipo'] ?? 'Manual') === 'Automatico' ? 'Automatico' : 'Manual';
        $usuarioId = $tipo === 'Manual' ? (int)$_SESSION['user']['id'] : null;

        try {
            $result = $this->backupService->generateBackup($tipo, $usuarioId);
            $this->setFlash(
                'success',
                "Copia de seguridad ({$result['tipo']}) generada exitosamente: {$result['nombre_archivo']} ({$result['tamano_kb']} KB)."
            );
        } catch (Throwable $e) {
            $this->setFlash('error', 'Error al generar el backup SQL: ' . $e->getMessage());
        }

        $this->redirect('/admin/backups');
    }

    /**
     * Descarga el archivo .sql generado (HU-03 Escenario 2, RN-02: Exclusivo para Administrador)
     */
    public function download(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $backup = $this->backupService->findById($id);

        if (!$backup || !file_exists($backup['full_path'])) {
            $this->setFlash('error', 'El archivo de respaldo solicitado no existe.');
            $this->redirect('/admin/backups');
        }

        AuditLogger::log(
            (int)$_SESSION['user']['id'],
            'Sistema',
            'Descargó backup SQL',
            'Archivo descargado: ' . $backup['nombre_archivo']
        );

        header('Content-Description: File Transfer');
        header('Content-Type: application/sql; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . basename($backup['nombre_archivo']) . '"');
        header('Content-Length: ' . filesize($backup['full_path']));
        header('Cache-Control: must-revalidate');
        header('Pragma: public');

        readfile($backup['full_path']);
        exit;
    }
}
