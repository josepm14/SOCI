<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Config\Database;
use App\Core\Controller;
use PDO;

class DashboardController extends Controller
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Redirecciona y renderiza el Dashboard específico según el rol autenticado (HU-01 Escenario 1)
     */
    public function index(): void
    {
        $user = $_SESSION['user'];
        $rol = $user['rol'];
        $institucionId = (int)$user['institucion_id'];

        $stats = [];
        $recentLogs = [];
        $assignedUnits = [];

        if ($rol === 'Administrador') {
            $stats = [
                'instituciones_activas' => (int)$this->db->query("SELECT COUNT(*) FROM Instituciones WHERE estado = 1 AND suscripcion_fin >= CURDATE()")->fetchColumn(),
                'usuarios_activos'      => (int)$this->db->query("SELECT COUNT(*) FROM Usuarios WHERE estado = 1")->fetchColumn(),
                'documentos_generados'  => (int)$this->db->query("SELECT COUNT(*) FROM Documentos_Academicos WHERE activo = 1")->fetchColumn(),
                'total_logs'            => (int)$this->db->query("SELECT COUNT(*) FROM Auditoria_Logs")->fetchColumn(),
                'total_backups'         => (int)$this->db->query("SELECT COUNT(*) FROM Backups_Sistema")->fetchColumn(),
            ];

            $stmtLogs = $this->db->query("
                SELECT a.id, a.timestamp, u.email AS usuario_email, a.ip_address, a.accion, a.detalle, a.modulo
                FROM Auditoria_Logs a
                INNER JOIN Usuarios u ON a.usuario_id = u.id
                ORDER BY a.timestamp DESC, a.id DESC
                LIMIT 5
            ");
            $recentLogs = $stmtLogs->fetchAll();
        } elseif ($rol === 'Director') {
            $stmtProg = $this->db->prepare("SELECT COUNT(*) FROM Programas_Estudio WHERE institucion_id = :id AND estado = 1");
            $stmtProg->execute([':id' => $institucionId]);

            $stmtUd = $this->db->prepare("
                SELECT COUNT(*) FROM Unidades_Didacticas ud
                INNER JOIN Programas_Estudio p ON ud.programa_id = p.id
                WHERE p.institucion_id = :id AND ud.estado = 1
            ");
            $stmtUd->execute([':id' => $institucionId]);

            $stmtDoc = $this->db->prepare("
                SELECT COUNT(*) FROM Usuarios u
                INNER JOIN Roles r ON u.rol_id = r.id
                WHERE u.institucion_id = :id AND r.nombre_rol = 'Docente' AND u.estado = 1
            ");
            $stmtDoc->execute([':id' => $institucionId]);

            $stmtSil = $this->db->prepare("
                SELECT COUNT(*) FROM Documentos_Academicos da
                INNER JOIN Docente_Unidad du ON da.docente_unidad_id = du.id
                INNER JOIN Usuarios u ON du.usuario_id = u.id
                WHERE u.institucion_id = :id AND da.estado = 'Aprobado' AND da.activo = 1
            ");
            $stmtSil->execute([':id' => $institucionId]);

            $stats = [
                'programas_cnof'      => (int)$stmtProg->fetchColumn(),
                'unidades_didacticas' => (int)$stmtUd->fetchColumn(),
                'docentes_activos'    => (int)$stmtDoc->fetchColumn(),
                'documentos_aprobados'=> (int)$stmtSil->fetchColumn()
            ];
        } else {
            // Rol: Docente (HU-07 RN-01: solo visualiza lo asignado)
            $stmtAsignadas = $this->db->prepare("
                SELECT du.id AS docente_unidad_id,
                       du.semestre,
                       ud.id AS unidad_id,
                       ud.nombre AS unidad_nombre,
                       ud.creditos,
                       ud.horas,
                       p.nombre_programa,
                       p.codigo_cnof,
                       (SELECT COUNT(*) FROM Documentos_Academicos da WHERE da.docente_unidad_id = du.id AND da.tipo = 'Silabo' AND da.activo = 1) AS tiene_silabo,
                       (SELECT COUNT(*) FROM Documentos_Academicos da WHERE da.docente_unidad_id = du.id AND da.tipo = 'Sesion' AND da.activo = 1) AS total_sesiones,
                       (SELECT COUNT(*) FROM Documentos_Academicos da WHERE da.docente_unidad_id = du.id AND da.tipo = 'Rubrica' AND da.activo = 1) AS total_rubricas
                FROM Docente_Unidad du
                INNER JOIN Unidades_Didacticas ud ON du.unidad_id = ud.id
                INNER JOIN Programas_Estudio p ON ud.programa_id = p.id
                WHERE du.usuario_id = :uid AND du.estado = 1
                ORDER BY du.semestre DESC, ud.nombre ASC
            ");
            $stmtAsignadas->execute([':uid' => (int)$user['id']]);
            $assignedUnits = $stmtAsignadas->fetchAll();

            $stats = [
                'cursos_asignados' => count($assignedUnits),
                'silabos'          => array_sum(array_column($assignedUnits, 'tiene_silabo')),
                'sesiones'         => array_sum(array_column($assignedUnits, 'total_sesiones')),
                'instrumentos'     => array_sum(array_column($assignedUnits, 'total_rubricas'))
            ];
        }

        $this->view('dashboard/index', [
            'title'         => 'Dashboard ' . $rol . ' — SOCI',
            'activeMenu'    => 'dashboard',
            'user'          => $user,
            'stats'         => $stats,
            'recentLogs'    => $recentLogs,
            'assignedUnits' => $assignedUnits,
            'flash'         => $this->getFlash()
        ]);
    }
}
