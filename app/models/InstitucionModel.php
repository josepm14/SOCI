<?php
declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;

class InstitucionModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Obtiene métricas resumen de suscripciones B2B (HU-04)
     */
    public function getSummaryStats(): array
    {
        $totalActivas = (int)$this->db->query("
            SELECT COUNT(*) FROM Instituciones
            WHERE estado = 1 AND suscripcion_fin >= CURDATE()
        ")->fetchColumn();

        $porVencer = (int)$this->db->query("
            SELECT COUNT(*) FROM Instituciones
            WHERE estado = 1 AND suscripcion_fin BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)
        ")->fetchColumn();

        $vencidas = (int)$this->db->query("
            SELECT COUNT(*) FROM Instituciones
            WHERE estado = 0 OR suscripcion_fin < CURDATE()
        ")->fetchColumn();

        return [
            'activas'    => $totalActivas,
            'por_vencer' => $porVencer,
            'vencidas'   => $vencidas
        ];
    }

    /**
     * Lista las instituciones paginadas (máx. 15 registros - Design System 5.5) con conteo de usuarios y programas
     */
    public function getPaginated(string $search = '', string $filtroEstado = '', int $page = 1, int $perPage = ITEMS_PER_PAGE): array
    {
        $where = ['1=1'];
        $params = [];

        if ($search !== '') {
            $where[] = '(i.nombre LIKE :s1 OR i.ruc LIKE :s2 OR i.dominio_correo LIKE :s3)';
            $params[':s1'] = "%{$search}%";
            $params[':s2'] = "%{$search}%";
            $params[':s3'] = "%{$search}%";
        }

        if ($filtroEstado === 'vigente') {
            $where[] = 'i.estado = 1 AND i.suscripcion_fin >= CURDATE()';
        } elseif ($filtroEstado === 'vencida') {
            $where[] = '(i.estado = 0 OR i.suscripcion_fin < CURDATE())';
        }

        $whereSql = implode(' AND ', $where);

        $countStmt = $this->db->prepare("SELECT COUNT(*) FROM Instituciones i WHERE {$whereSql}");
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();

        $totalPages = max(1, (int)ceil($total / $perPage));
        $page = max(1, min($page, $totalPages));
        $offset = ($page - 1) * $perPage;

        $sql = "
            SELECT i.*,
                   (SELECT COUNT(*) FROM Usuarios u WHERE u.institucion_id = i.id AND u.estado = 1) AS total_usuarios,
                   (SELECT COUNT(*) FROM Programas_Estudio p WHERE p.institucion_id = i.id AND p.estado = 1) AS total_programas
            FROM Instituciones i
            WHERE {$whereSql}
            ORDER BY i.id ASC
            LIMIT :limit OFFSET :offset
        ";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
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

    public function getAllActive(): array
    {
        $stmt = $this->db->query("SELECT id, nombre, ruc, dominio_correo, suscripcion_fin, estado FROM Instituciones ORDER BY nombre ASC");
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM Instituciones WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function existsRuc(string $ruc, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM Instituciones WHERE ruc = :ruc AND id != :id");
            $stmt->execute([':ruc' => $ruc, ':id' => $excludeId]);
        } else {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM Instituciones WHERE ruc = :ruc");
            $stmt->execute([':ruc' => $ruc]);
        }
        return (int)$stmt->fetchColumn() > 0;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO Instituciones (nombre, ruc, dominio_correo, suscripcion_fin, estado)
            VALUES (:nombre, :ruc, :dominio_correo, :suscripcion_fin, :estado)
        ");
        $stmt->execute([
            ':nombre'          => $data['nombre'],
            ':ruc'             => $data['ruc'],
            ':dominio_correo'  => $data['dominio_correo'],
            ':suscripcion_fin' => $data['suscripcion_fin'],
            ':estado'          => (int)$data['estado']
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $stmt = $this->db->prepare("
            UPDATE Instituciones
            SET nombre = :nombre,
                ruc = :ruc,
                dominio_correo = :dominio_correo,
                suscripcion_fin = :suscripcion_fin,
                estado = :estado
            WHERE id = :id
        ");
        $stmt->execute([
            ':nombre'          => $data['nombre'],
            ':ruc'             => $data['ruc'],
            ':dominio_correo'  => $data['dominio_correo'],
            ':suscripcion_fin' => $data['suscripcion_fin'],
            ':estado'          => (int)$data['estado'],
            ':id'              => $id
        ]);
    }

    /**
     * Soft Delete (HU-05 RN-01): Cambia el estado lógico sin eliminar en cascada el historial académico
     */
    public function toggleEstado(int $id, int $nuevoEstado): void
    {
        $stmt = $this->db->prepare("UPDATE Instituciones SET estado = :estado WHERE id = :id");
        $stmt->execute([':estado' => $nuevoEstado, ':id' => $id]);
    }
}
