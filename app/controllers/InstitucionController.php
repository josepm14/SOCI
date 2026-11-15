<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\AuditLogger;
use App\Core\Controller;
use App\Models\InstitucionModel;

class InstitucionController extends Controller
{
    private InstitucionModel $institucionModel;

    public function __construct()
    {
        $this->institucionModel = new InstitucionModel();
    }

    /**
     * Vista principal de Instituciones (IESTP) y Suscripciones Globales B2B (HU-04)
     */
    public function index(): void
    {
        $search = trim((string)($_GET['search'] ?? ''));
        $estado = trim((string)($_GET['estado'] ?? ''));
        $page = max(1, (int)($_GET['page'] ?? 1));

        $pagination = $this->institucionModel->getPaginated($search, $estado, $page, ITEMS_PER_PAGE);
        $summary = $this->institucionModel->getSummaryStats();

        $this->view('admin/instituciones', [
            'title'         => 'Instituciones (IESTP) y Suscripciones B2B — SOCI',
            'activeMenu'    => 'instituciones',
            'user'          => $_SESSION['user'],
            'summary'       => $summary,
            'instituciones' => $pagination['data'],
            'pagination'    => $pagination,
            'search'        => $search,
            'filtroEstado'  => $estado,
            'errorModal'    => $_SESSION['inst_error'] ?? null,
            'flash'         => $this->getFlash()
        ]);
        unset($_SESSION['inst_error']);
    }

    /**
     * Crea o actualiza una Institución (IESTP) y su vigencia de suscripción B2B (HU-04 Escenarios 1 y 2)
     */
    public function save(): void
    {
        $id = (int)($_POST['id'] ?? 0);
        $nombre = trim((string)($_POST['nombre'] ?? ''));
        $ruc = trim((string)($_POST['ruc'] ?? ''));
        $dominio = strtolower(trim((string)($_POST['dominio_correo'] ?? '')));
        $suscripcionFin = trim((string)($_POST['suscripcion_fin'] ?? ''));
        $estado = isset($_POST['estado']) ? (int)$_POST['estado'] : 1;

        if ($nombre === '' || $ruc === '' || $dominio === '' || $suscripcionFin === '') {
            $_SESSION['inst_error'] = 'Todos los campos obligatorios del IESTP deben completarse.';
            $this->redirect('/admin/instituciones');
        }

        // HU-04 RN-02: El campo RUC debe contener exactamente 11 dígitos numéricos
        if (!preg_match('/^[0-9]{11}$/', $ruc)) {
            $_SESSION['inst_error'] = 'El RUC institucional debe contener exactamente 11 dígitos numéricos.';
            $this->redirect('/admin/instituciones');
        }

        // HU-04 RN-02: Unicidad de RUC
        if ($this->institucionModel->existsRuc($ruc, $id > 0 ? $id : null)) {
            $_SESSION['inst_error'] = 'El RUC ingresado (' . $ruc . ') ya se encuentra registrado en otra institución.';
            $this->redirect('/admin/instituciones');
        }

        $payload = [
            'nombre'          => $nombre,
            'ruc'             => $ruc,
            'dominio_correo'  => ltrim($dominio, '@'),
            'suscripcion_fin' => $suscripcionFin,
            'estado'          => $estado === 1 ? 1 : 0
        ];

        if ($id > 0) {
            $this->institucionModel->update($id, $payload);
            AuditLogger::log(
                (int)$_SESSION['user']['id'],
                'Instituciones',
                'Actualizó institución B2B',
                "IESTP #{$id}: {$nombre} (RUC: {$ruc}, Fin suscripción: {$suscripcionFin})"
            );
            $this->setFlash('success', "Institución \"{$nombre}\" y su vigencia B2B actualizadas exitosamente.");
        } else {
            $newId = $this->institucionModel->create($payload);
            AuditLogger::log(
                (int)$_SESSION['user']['id'],
                'Instituciones',
                'Registró institución B2B',
                "Alta de IESTP #{$newId}: {$nombre} (RUC: {$ruc}, Fin suscripción: {$suscripcionFin})"
            );
            $this->setFlash('success', "Institución \"{$nombre}\" registrada exitosamente en el entorno SaaS.");
        }

        $this->redirect('/admin/instituciones');
    }

    /**
     * Baja lógica o reactivación (Soft Delete - HU-05 RN-01 y HU-04 RN-01)
     */
    public function toggle(): void
    {
        $id = (int)($_POST['id'] ?? 0);
        $inst = $this->institucionModel->findById($id);

        if (!$inst) {
            $this->setFlash('error', 'Institución no encontrada.');
            $this->redirect('/admin/instituciones');
        }

        $nuevoEstado = (int)$inst['estado'] === 1 ? 0 : 1;
        $this->institucionModel->toggleEstado($id, $nuevoEstado);

        $accionTexto = $nuevoEstado === 1 ? 'Reactivó institución' : 'Desactivó institución (Soft Delete)';
        AuditLogger::log(
            (int)$_SESSION['user']['id'],
            'Instituciones',
            $accionTexto,
            "IESTP: {$inst['nombre']} (RUC: {$inst['ruc']})"
        );

        $this->setFlash(
            $nuevoEstado === 1 ? 'success' : 'warning',
            $nuevoEstado === 1
                ? "Acceso institucional reactivado para \"{$inst['nombre']}\"."
                : "Se aplicó baja lógica (Soft Delete) a \"{$inst['nombre']}\" preservando su historial académico."
        );
        $this->redirect('/admin/instituciones');
    }
}
