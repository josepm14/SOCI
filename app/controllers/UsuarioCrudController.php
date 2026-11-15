<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\AuditLogger;
use App\Core\Controller;
use App\Models\InstitucionModel;
use App\Models\UsuarioModel;

class UsuarioCrudController extends Controller
{
    private UsuarioModel $usuarioModel;
    private InstitucionModel $institucionModel;

    public function __construct()
    {
        $this->usuarioModel = new UsuarioModel();
        $this->institucionModel = new InstitucionModel();
    }

    /**
     * Vista de Administración Integral de Usuarios y Roles con Soft Delete (HU-05)
     */
    public function index(): void
    {
        $filters = [
            'search'         => trim((string)($_GET['search'] ?? '')),
            'institucion_id' => trim((string)($_GET['institucion_id'] ?? '')),
            'rol_id'         => trim((string)($_GET['rol_id'] ?? '')),
            'estado'         => trim((string)($_GET['estado'] ?? ''))
        ];
        $page = max(1, (int)($_GET['page'] ?? 1));

        $pagination = $this->usuarioModel->getPaginated($filters, $page, ITEMS_PER_PAGE);

        $this->view('admin/usuarios', [
            'title'         => 'Administración de Usuarios y CRUDs (Soft Delete) — SOCI',
            'activeMenu'    => 'usuarios',
            'user'          => $_SESSION['user'],
            'usuarios'      => $pagination['data'],
            'pagination'    => $pagination,
            'filters'       => $filters,
            'instituciones' => $this->institucionModel->getAllActive(),
            'roles'         => $this->usuarioModel->getRoles(),
            'errorModal'    => $_SESSION['user_crud_error'] ?? null,
            'flash'         => $this->getFlash()
        ]);
        unset($_SESSION['user_crud_error']);
    }

    /**
     * Crea o actualiza un usuario aplicando validaciones de dominio, Bcrypt e integridad 3FN (HU-05 E1, RN-02, RN-03)
     */
    public function save(): void
    {
        $id = (int)($_POST['id'] ?? 0);
        $institucionId = (int)($_POST['institucion_id'] ?? 0);
        $rolId = (int)($_POST['rol_id'] ?? 0);
        $nombre = trim((string)($_POST['nombre'] ?? ''));
        $email = strtolower(trim((string)($_POST['email'] ?? '')));
        $password = (string)($_POST['password'] ?? '');
        $estado = isset($_POST['estado']) ? (int)$_POST['estado'] : 1;

        if ($institucionId <= 0 || $rolId <= 0 || $nombre === '' || $email === '') {
            $_SESSION['user_crud_error'] = 'Todos los campos obligatorios del usuario deben completarse.';
            $this->redirect('/admin/usuarios');
        }

        if (!$this->usuarioModel->isAuthorizedDomain($email)) {
            $_SESSION['user_crud_error'] = 'Correo no autorizado. Debe pertenecer a un dominio institucional registrado.';
            $this->redirect('/admin/usuarios');
        }

        if ($this->usuarioModel->existsEmail($email, $id > 0 ? $id : null)) {
            $_SESSION['user_crud_error'] = 'El correo electrónico (' . $email . ') ya está registrado en el sistema.';
            $this->redirect('/admin/usuarios');
        }

        if ($id === 0 && mb_strlen($password) < 8) {
            $_SESSION['user_crud_error'] = 'La contraseña inicial debe tener al menos 8 caracteres (Cifrado Bcrypt obligatorio).';
            $this->redirect('/admin/usuarios');
        }

        if ($id > 0 && $password !== '' && mb_strlen($password) < 8) {
            $_SESSION['user_crud_error'] = 'Si deseas actualizar la contraseña, debe tener un mínimo de 8 caracteres.';
            $this->redirect('/admin/usuarios');
        }

        $payload = [
            'institucion_id' => $institucionId,
            'rol_id'         => $rolId,
            'nombre'         => $nombre,
            'email'          => $email,
            'password'       => $password,
            'estado'         => $estado === 1 ? 1 : 0
        ];

        if ($id > 0) {
            $this->usuarioModel->update($id, $payload);
            AuditLogger::log(
                (int)$_SESSION['user']['id'],
                'Usuarios',
                'Actualizó datos',
                "Perfil de usuario actualizado: {$nombre} ({$email})"
            );
            $this->setFlash('success', "Registro de usuario \"{$nombre}\" actualizado correctamente.");
        } else {
            $newId = $this->usuarioModel->create($payload);
            AuditLogger::log(
                (int)$_SESSION['user']['id'],
                'Usuarios',
                'Registró usuario',
                "Nuevo usuario #{$newId}: {$nombre} ({$email})"
            );
            $this->setFlash('success', "Usuario \"{$nombre}\" creado exitosamente con contraseña encriptada en Bcrypt.");
        }

        $this->redirect('/admin/usuarios');
    }

    /**
     * Baja lógica (Soft Delete) para proteger el historial académico ligado (HU-05 Escenario 2, RN-01)
     */
    public function toggle(): void
    {
        $id = (int)($_POST['id'] ?? 0);
        if ($id === (int)$_SESSION['user']['id']) {
            $this->setFlash('warning', 'No puedes desactivar tu propia sesión de Administrador activa.');
            $this->redirect('/admin/usuarios');
        }

        $target = $this->usuarioModel->findById($id);
        if (!$target) {
            $this->setFlash('error', 'Usuario no encontrado.');
            $this->redirect('/admin/usuarios');
        }

        $nuevoEstado = (int)$target['estado'] === 1 ? 0 : 1;
        $this->usuarioModel->toggleEstado($id, $nuevoEstado);

        $accion = $nuevoEstado === 1 ? 'Reactivó usuario' : 'Desactivó registro (Soft Delete)';
        AuditLogger::log(
            (int)$_SESSION['user']['id'],
            'Usuarios',
            $accion,
            "Usuario: {$target['nombre']} ({$target['email']})"
        );

        $this->setFlash(
            $nuevoEstado === 1 ? 'success' : 'warning',
            $nuevoEstado === 1
                ? "Cuenta de \"{$target['nombre']}\" reactivada."
                : "Se aplicó Soft Delete (estado = 0) a \"{$target['nombre']}\" preservando intacto su historial académico y de auditoría."
        );
        $this->redirect('/admin/usuarios');
    }
}
