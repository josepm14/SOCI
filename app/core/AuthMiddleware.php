<?php
declare(strict_types=1);

namespace App\Core;

use App\Config\Database;

class AuthMiddleware
{
    /**
     * Valida autenticación activa, estado del usuario/institución y permisos RBAC (HU-01 E4, RN-01 y HU-04 RN-01)
     */
    public static function authorize(array $allowedRoles = []): void
    {
        if (empty($_SESSION['user'])) {
            $_SESSION['flash'] = [
                'type'    => 'warning',
                'message' => 'Debes iniciar sesión para acceder a la plataforma.'
            ];
            header('Location: ' . url('/login'));
            exit;
        }

        // Revalidar en tiempo real el estado del usuario y la suscripción de su institución (HU-01 RN-01 / HU-04 RN-01)
        $db = Database::getConnection();
        $stmt = $db->prepare("
            SELECT u.estado AS usuario_estado,
                   r.nombre_rol,
                   i.nombre AS institucion_nombre,
                   i.estado AS institucion_estado,
                   i.suscripcion_fin
            FROM Usuarios u
            INNER JOIN Roles r ON u.rol_id = r.id
            INNER JOIN Instituciones i ON u.institucion_id = i.id
            WHERE u.id = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => $_SESSION['user']['id']]);
        $current = $stmt->fetch();

        if (!$current || (int)$current['usuario_estado'] !== 1) {
            session_destroy();
            session_start();
            $_SESSION['login_error'] = 'Tu cuenta de usuario ha sido desactivada. Contacta al administrador.';
            header('Location: ' . url('/login'));
            exit;
        }

        // Si no es Administrador global, verificar que la institución esté activa y con suscripción vigente (HU-04 RN-01)
        if ($current['nombre_rol'] !== 'Administrador') {
            $hoy = date('Y-m-d');
            if ((int)$current['institucion_estado'] !== 1 || $current['suscripcion_fin'] < $hoy) {
                AuditLogger::log(
                    (int)$_SESSION['user']['id'],
                    'Sistema',
                    'Acceso bloqueado por suscripción',
                    'Institución vencida o suspendida: ' . $current['institucion_nombre']
                );
                session_destroy();
                session_start();
                $_SESSION['login_error'] = 'La suscripción institucional de "' . $current['institucion_nombre'] . '" se encuentra vencida o suspendida.';
                header('Location: ' . url('/login'));
                exit;
            }
        }

        // Validar rol permitido (HU-01 Escenario 4: Restricción de Rutas según Rol)
        $userRole = $current['nombre_rol'];
        $_SESSION['user']['rol'] = $userRole;

        if (!in_array('*', $allowedRoles, true) && !in_array($userRole, $allowedRoles, true)) {
            AuditLogger::log(
                (int)$_SESSION['user']['id'],
                'Sistema',
                'Acceso denegado RBAC',
                'Intento de acceso a ruta no autorizada para el rol ' . $userRole . ': ' . ($_SERVER['REQUEST_URI'] ?? '')
            );

            $_SESSION['flash'] = [
                'type'    => 'error',
                'message' => 'Acceso restringido: Tu perfil (' . $userRole . ') no tiene permisos para acceder a ese módulo.'
            ];
            header('Location: ' . url('/dashboard'));
            exit;
        }
    }
}
