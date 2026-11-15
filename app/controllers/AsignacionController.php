<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\AuditLogger;
use App\Core\Controller;
use App\Models\AsignacionModel;
use App\Models\CnofModel;
use App\Models\UsuarioModel;

class AsignacionController extends Controller
{
    private AsignacionModel $asignacionModel;
    private CnofModel $cnofModel;
    private UsuarioModel $usuarioModel;

    public function __construct()
    {
        $this->asignacionModel = new AsignacionModel();
        $this->cnofModel = new CnofModel();
        $this->usuarioModel = new UsuarioModel();
    }

    /**
     * Renderiza la vista "Asignación de Programas a Docentes" (Sección 14.4 / HU-07)
     */
    public function index(): void
    {
        $user = $_SESSION['user'];
        $institucionId = $user['rol'] === 'Administrador' ? null : (int)$user['institucion_id'];

        $programaFiltro = (int)($_GET['programa_id'] ?? 0);
        $docenteFiltro = (int)($_GET['docente_id'] ?? 0);
        $searchDocente = trim((string)($_GET['search_docente'] ?? ''));

        $programas = $this->cnofModel->getProgramas($institucionId);
        $unidades = $this->cnofModel->getUnidadesConIndicadores($institucionId, $programaFiltro > 0 ? $programaFiltro : null);
        $docentes = $this->asignacionModel->getDocentesDisponibles($institucionId, $searchDocente);
        $asignaciones = $this->asignacionModel->getAsignacionesAgrupadas($institucionId, $programaFiltro, $docenteFiltro);

        $this->view('director/asignacion', [
            'title'          => 'Asignación de Programas a Docentes — SOCI',
            'activeMenu'     => 'asignacion',
            'user'           => $user,
            'programas'      => $programas,
            'unidades'       => $unidades,
            'docentes'       => $docentes,
            'asignaciones'   => $asignaciones,
            'programaFiltro' => $programaFiltro,
            'docenteFiltro'  => $docenteFiltro,
            'searchDocente'  => $searchDocente,
            'flash'          => $this->getFlash()
        ]);
    }

    /**
     * Vincula Docente -> Unidad Didáctica por semestre lectivo (HU-07 Escenario 1, RN-02, RN-03)
     */
    public function store(): void
    {
        $usuarioId = (int)($_POST['usuario_id'] ?? 0);
        $semestre = trim((string)($_POST['semestre'] ?? '2025-II'));
        $unidadesIds = $_POST['unidades_ids'] ?? [];

        if (!is_array($unidadesIds)) {
            $unidadesIds = [$unidadesIds];
        }
        $unidadesIds = array_values(array_filter(array_map('intval', $unidadesIds)));

        if ($usuarioId <= 0 || empty($unidadesIds) || $semestre === '') {
            $this->setFlash('warning', 'Selecciona un docente activo, un semestre y al menos una Unidad Didáctica.');
            $this->redirect('/director/asignacion');
        }

        // HU-07 RN-02: Validar que el docente esté activo y pertenezca a la institución
        $docente = $this->usuarioModel->findById($usuarioId);
        if (!$docente || $docente['nombre_rol'] !== 'Docente' || (int)$docente['estado'] !== 1) {
            $this->setFlash('error', 'Solo se pueden asignar Unidades Didácticas a usuarios con rol Docente cuyo estado sea Activo.');
            $this->redirect('/director/asignacion');
        }

        if ($_SESSION['user']['rol'] !== 'Administrador' && (int)$docente['institucion_id'] !== (int)$_SESSION['user']['institucion_id']) {
            $this->setFlash('error', 'No puedes asignar unidades a un docente de otra institución.');
            $this->redirect('/director/asignacion');
        }

        $creadas = 0;
        $duplicadas = 0;

        foreach ($unidadesIds as $unidadId) {
            $idAsig = $this->asignacionModel->asignar($usuarioId, $unidadId, $semestre);
            if ($idAsig > 0) {
                $creadas++;
            } else {
                $duplicadas++;
            }
        }

        if ($creadas > 0) {
            AuditLogger::log(
                (int)$_SESSION['user']['id'],
                'Académico',
                'Asignó Unidades Didácticas',
                "Docente: {$docente['nombre']} ({$creadas} U.D. en semestre {$semestre})"
            );
            $msg = "Se asignaron {$creadas} Unidad(es) Didáctica(s) a {$docente['nombre']} para el semestre {$semestre}.";
            if ($duplicadas > 0) {
                $msg .= " ({$duplicadas} ya estaban asignadas previamente).";
            }
            $this->setFlash('success', $msg);
        } else {
            // HU-07 RN-03: Evitar duplicidad
            $this->setFlash('warning', "La(s) Unidad(es) Didáctica(s) seleccionada(s) ya estaban asignadas a {$docente['nombre']} en el semestre {$semestre}.");
        }

        $this->redirect('/director/asignacion');
    }

    /**
     * Permite al Director autorizar / activar o desactivar a un docente de su institución (HU-07 Descripción)
     */
    public function toggleDocente(): void
    {
        $docenteId = (int)($_POST['usuario_id'] ?? 0);
        $docente = $this->usuarioModel->findById($docenteId);

        if (!$docente || $docente['nombre_rol'] !== 'Docente') {
            $this->setFlash('error', 'Docente no encontrado.');
            $this->redirect('/director/asignacion');
        }

        if ($_SESSION['user']['rol'] !== 'Administrador' && (int)$docente['institucion_id'] !== (int)$_SESSION['user']['institucion_id']) {
            $this->setFlash('error', 'Acceso no autorizado sobre este docente.');
            $this->redirect('/director/asignacion');
        }

        $nuevoEstado = (int)$docente['estado'] === 1 ? 0 : 1;
        $this->usuarioModel->toggleEstado($docenteId, $nuevoEstado);

        AuditLogger::log(
            (int)$_SESSION['user']['id'],
            'Académico',
            $nuevoEstado === 1 ? 'Autorizó docente' : 'Suspendió docente',
            "Docente: {$docente['nombre']} ({$docente['email']})"
        );

        $this->setFlash(
            $nuevoEstado === 1 ? 'success' : 'warning',
            $nuevoEstado === 1
                ? "Docente \"{$docente['nombre']}\" autorizado y activado para recibir carga académica."
                : "Docente \"{$docente['nombre']}\" puesto en estado inactivo."
        );
        $this->redirect('/director/asignacion');
    }

    /**
     * Elimina lógicamente una asignación Docente -> Unidad Didáctica si no tiene documentos aprobados (HU-07 Escenario 3)
     */
    public function remove(): void
    {
        $asignacionId = (int)($_POST['asignacion_id'] ?? 0);
        $asig = $this->asignacionModel->findById($asignacionId);

        if (!$asig) {
            $this->setFlash('error', 'Asignación no encontrada.');
            $this->redirect('/director/asignacion');
        }

        if ((int)$asig['docs_aprobados'] > 0) {
            $this->setFlash('error', "No se puede retirar la unidad \"{$asig['unidad_nombre']}\" porque ya cuenta con documentos académicos aprobados en este semestre.");
            $this->redirect('/director/asignacion');
        }

        $this->asignacionModel->desactivarAsignacion($asignacionId);

        AuditLogger::log(
            (int)$_SESSION['user']['id'],
            'Académico',
            'Retiró asignación de Unidad Didáctica',
            "Docente: {$asig['docente_nombre']} - U.D.: {$asig['unidad_nombre']}"
        );

        $this->setFlash('success', "Se retiró la asignación de \"{$asig['unidad_nombre']}\" al docente {$asig['docente_nombre']}.");
        $this->redirect('/director/asignacion');
    }
}
