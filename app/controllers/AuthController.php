<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\AuditLogger;
use App\Core\Controller;
use App\Models\UsuarioModel;

class AuthController extends Controller
{
    private UsuarioModel $usuarioModel;

    public function __construct()
    {
        $this->usuarioModel = new UsuarioModel();
    }

    /**
     * Muestra la Interfaz de Autenticación (Sección 14.1 / UI-01: Login)
     */
    public function showLogin(): void
    {
        if (!empty($_SESSION['user'])) {
            $this->redirect('/dashboard');
        }

        $error = $_SESSION['login_error'] ?? null;
        $oldEmail = $_SESSION['old_email'] ?? '';
        unset($_SESSION['login_error'], $_SESSION['old_email']);

        $this->view('auth/login', [
            'title'    => 'Iniciar Sesión — SOCI | IESTP Todas las Artes',
            'error'    => $error,
            'oldEmail' => $oldEmail,
            'flash'    => $this->getFlash()
        ], null);
    }

    /**
     * Procesa el formulario de autenticación aplicando estrictamente UI-01 y HU-01 (Escenarios 1, 2, 3 y RN-01..RN-04)
     */
    public function login(): void
    {
        $email = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        $_SESSION['old_email'] = $email;

        if ($email === '' || $password === '') {
            $_SESSION['login_error'] = 'Por favor, ingresa tu correo electrónico institucional y contraseña.';
            $this->redirect('/login');
        }

        // HU-01 Escenario 2 y RN-03 (UI-01): Validación Regex de formato y dominio institucional autorizado
        if (!$this->usuarioModel->isAuthorizedDomain($email)) {
            $_SESSION['login_error'] = 'Correo no autorizado.';
            $this->redirect('/login');
        }

        // HU-01 RN-02 (UI-01): Validación de longitud mínima de contraseña (8 caracteres)
        if (mb_strlen($password) < 8) {
            $_SESSION['login_error'] = 'La contraseña debe tener un mínimo de 8 caracteres.';
            $this->redirect('/login');
        }

        $user = $this->usuarioModel->findByEmail($email);

        // HU-01 Escenario 3: Rechazo por credenciales inválidas (verificación Bcrypt RN-02)
        if (!$user || !password_verify($password, $user['password_hash'])) {
            if ($user) {
                AuditLogger::log(
                    (int)$user['id'],
                    'Sistema',
                    'Intento fallido de inicio de sesión',
                    'Contraseña incorrecta para: ' . $email
                );
            }
            $_SESSION['login_error'] = 'Credenciales inválidas. Verifica tu correo institucional y contraseña.';
            $this->redirect('/login');
        }

        // HU-01 Escenario 3 y RN-01: Verificar que el usuario se encuentre activo (Usuarios.estado = 1)
        if ((int)$user['estado'] !== 1) {
            AuditLogger::log(
                (int)$user['id'],
                'Sistema',
                'Acceso bloqueado (Usuario Inactivo)',
                'Intento de acceso con cuenta inactiva: ' . $email
            );
            $_SESSION['login_error'] = 'Tu cuenta de usuario se encuentra inactiva. Contacta al Director o Administrador.';
            $this->redirect('/login');
        }

        // HU-01 RN-01 y HU-04 RN-01: Verificar que la institución esté activa y con suscripción vigente
        $hoy = date('Y-m-d');
        if ($user['nombre_rol'] !== 'Administrador') {
            if ((int)$user['institucion_estado'] !== 1 || $user['suscripcion_fin'] < $hoy) {
                AuditLogger::log(
                    (int)$user['id'],
                    'Sistema',
                    'Acceso bloqueado (Suscripción Vencida)',
                    'IESTP con suscripción vencida: ' . $user['institucion_nombre']
                );
                $_SESSION['login_error'] = 'El acceso para "' . $user['institucion_nombre'] . '" está bloqueado por suscripción vencida.';
                $this->redirect('/login');
            }
        }

        // Regenerar ID de sesión por seguridad (Prevención de Session Fixation)
        session_regenerate_id(true);
        unset($_SESSION['old_email']);

        $_SESSION['user'] = [
            'id'                 => (int)$user['id'],
            'institucion_id'     => (int)$user['institucion_id'],
            'institucion_nombre' => $user['institucion_nombre'],
            'institucion_ruc'    => $user['institucion_ruc'],
            'suscripcion_fin'    => $user['suscripcion_fin'],
            'rol_id'             => (int)$user['rol_id'],
            'rol'                => $user['nombre_rol'],
            'nombre'             => $user['nombre'],
            'email'              => $user['email']
        ];

        $this->usuarioModel->updateLastLogin((int)$user['id']);

        // HU-02 Escenario 1: Registrar inicio de sesión en Auditoria_Logs
        AuditLogger::log(
            (int)$user['id'],
            'Sistema',
            'Inició sesión',
            'Acceso al sistema con rol ' . $user['nombre_rol']
        );

        $this->setFlash('success', 'Bienvenido(a), ' . $user['nombre'] . ' (' . $user['nombre_rol'] . ')');
        $this->redirect('/dashboard');
    }

    /**
     * Cierra la sesión activa y registra el evento en la bitácora de auditoría
     */
    public function logout(): void
    {
        if (!empty($_SESSION['user'])) {
            AuditLogger::log(
                (int)$_SESSION['user']['id'],
                'Sistema',
                'Cerró sesión',
                'Cierre de sesión voluntario'
            );
        }

        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();

        header('Location: ' . url('/login'));
        exit;
    }
}
