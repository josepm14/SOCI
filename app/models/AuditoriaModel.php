<?php
declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;

class AuditoriaModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Obtiene registros de auditoría filtrados y paginados (máx. 15 registros por vista - Design System 5.5)
     * Nota: Tabla estrictamente de solo lectura (HU-02 RN-01: sin métodos UPDATE ni DELETE)
     */
    public function getLogsPaginated(array $filters, int $page = 1, int $perPage = ITEMS_PER_PAGE): array
    {
        $where = ['1=1'];
        $params = [];

        if (!empty($filters['fecha_inicio'])) {
            $where[] = 'DATE(a.timestamp) >= :fecha_inicio';
            $params[':fecha_inicio'] = $filters['fecha_inicio'];
        }

        if (!empty($filters['fecha_fin'])) {
            $where[] = 'DATE(a.timestamp) <= :fecha_fin';
            $params[':fecha_fin'] = $filters['fecha_fin'];
        }

        if (!empty($filters['usuario_id'])) {
            $where[] = 'a.usuario_id = :usuario_id';
            $params[':usuario_id'] = (int)$filters['usuario_id'];
        }

        if (!empty($filters['accion'])) {
            $where[] = 'a.accion = :accion';
            $params[':accion'] = $filters['accion'];
        }

        $whereSql = implode(' AND ', $where);

        // Total de registros para paginación
        $countStmt = $this->db->prepare("
            SELECT COUNT(*)
            FROM Auditoria_Logs a
            INNER JOIN Usuarios u ON a.usuario_id = u.id
            WHERE {$whereSql}
        ");
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();

        $totalPages = max(1, (int)ceil($total / $perPage));
        $page = max(1, min($page, $totalPages));
        $offset = ($page - 1) * $perPage;

        $sql = "
            SELECT a.id,
                   a.usuario_id,
                   u.email AS usuario_email,
                   u.nombre AS usuario_nombre,
                   r.nombre_rol,
                   a.modulo,
                   a.accion,
                   a.detalle,
                   a.ip_address,
                   a.timestamp
            FROM Auditoria_Logs a
            INNER JOIN Usuarios u ON a.usuario_id = u.id
            INNER JOIN Roles r ON u.rol_id = r.id
            WHERE {$whereSql}
            ORDER BY a.timestamp DESC, a.id DESC
            LIMIT :limit OFFSET :offset
        ";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'data'        => $stmt->fetchAll(),
            'total'       => $total,
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => $totalPages
        ];
    }

    /**
     * Obtiene todos los registros filtrados sin límite de página para exportación de bitácora (HU-02 Escenario 3)
     */
    public function getAllForExport(array $filters): array
    {
        $where = ['1=1'];
        $params = [];

        if (!empty($filters['fecha_inicio'])) {
            $where[] = 'DATE(a.timestamp) >= :fecha_inicio';
            $params[':fecha_inicio'] = $filters['fecha_inicio'];
        }

        if (!empty($filters['fecha_fin'])) {
            $where[] = 'DATE(a.timestamp) <= :fecha_fin';
            $params[':fecha_fin'] = $filters['fecha_fin'];
        }

        if (!empty($filters['usuario_id'])) {
            $where[] = 'a.usuario_id = :usuario_id';
            $params[':usuario_id'] = (int)$filters['usuario_id'];
        }

        if (!empty($filters['accion'])) {
            $where[] = 'a.accion = :accion';
            $params[':accion'] = $filters['accion'];
        }

        $whereSql = implode(' AND ', $where);

        $stmt = $this->db->prepare("
            SELECT a.id,
                   a.timestamp,
                   u.email AS usuario_email,
                   u.nombre AS usuario_nombre,
                   r.nombre_rol,
                   a.ip_address,
                   a.accion,
                   a.detalle,
                   a.modulo
            FROM Auditoria_Logs a
            INNER JOIN Usuarios u ON a.usuario_id = u.id
            INNER JOIN Roles r ON u.rol_id = r.id
            WHERE {$whereSql}
            ORDER BY a.timestamp DESC, a.id DESC
        ");
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Obtiene la lista de acciones únicas registradas para el filtro desplegable (UI 14.2)
     */
    public function getDistinctActions(): array
    {
        $stmt = $this->db->query("SELECT DISTINCT accion FROM Auditoria_Logs ORDER BY accion ASC");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
