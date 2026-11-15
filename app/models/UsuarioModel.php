<?php
declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;

class UsuarioModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Busca un usuario por email incluyendo datos de Rol e Institución (HU-01)
     */
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare("
            SELECT u.id,
                   u.institucion_id,
                   u.rol_id,
                   u.nombre,
                   u.email,
                   u.password_hash,
                   u.estado,
                   u.ultimo_acceso,
                   r.nombre_rol,
                   i.nombre AS institucion_nombre,
                   i.ruc AS institucion_ruc,
                   i.dominio_correo,
                   i.suscripcion_fin,
                   i.estado AS institucion_estado
            FROM Usuarios u
            INNER JOIN Roles r ON u.rol_id = r.id
            INNER JOIN Instituciones i ON u.institucion_id = i.id
            WHERE u.email = :email
            LIMIT 1
        ");
        $stmt->execute([':email' => $email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT u.*, r.nombre_rol, i.nombre AS institucion_nombre
            FROM Usuarios u
            INNER JOIN Roles r ON u.rol_id = r.id
            INNER JOIN Instituciones i ON u.institucion_id = i.id
            WHERE u.id = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Verifica si el dominio del correo electrónico pertenece a una institución autorizada o formato educativo (.edu.pe)
     */
    public function isAuthorizedDomain(string $email): bool
    {
        if (!preg_match('/^[a-zA-Z0-9._%+-]+@([a-zA-Z0-9.-]+\.[a-zA-Z]{2,})$/', $email, $matches)) {
            return false;
        }

        $domain = strtolower($matches[1]);

        $allowedDefaults = [
            'iestptodaslasartes.edu.pe',
            'iestp.edu.pe',
            'iestpabancay.edu.pe'
        ];

        if (in_array($domain, $allowedDefaults, true) || str_ends_with($domain, '.edu.pe')) {
            return true;
        }

        $stmt = $this->db->prepare("
            SELECT COUNT(*) FROM Instituciones
            WHERE LOWER(dominio_correo) = :domain AND estado = 1
        ");
        $stmt->execute([':domain' => $domain]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function updateLastLogin(int $userId): void
    {
        $stmt = $this->db->prepare("UPDATE Usuarios SET ultimo_acceso = NOW() WHERE id = :id");
        $stmt->execute([':id' => $userId]);
    }

    public function getAllForFilter(): array
    {
        $stmt = $this->db->query("
            SELECT id, nombre, email
            FROM Usuarios
            ORDER BY email ASC
        ");
        return $stmt->fetchAll();
    }

    public function getRoles(): array
    {
        return $this->db->query("SELECT id, nombre_rol, descripcion FROM Roles ORDER BY id ASC")->fetchAll();
    }

    /**
     * Lista usuarios paginados y filtrados para el CRUD Maestro (HU-05: máx. 15 registros por vista)
     */
    public function getPaginated(array $filters, int $page = 1, int $perPage = ITEMS_PER_PAGE): array
    {
        $where = ['1=1'];
        $params = [];

        if (!empty($filters['search'])) {
            $where[] = '(u.nombre LIKE :s1 OR u.email LIKE :s2)';
            $params[':s1'] = '%' . $filters['search'] . '%';
            $params[':s2'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['institucion_id'])) {
            $where[] = 'u.institucion_id = :inst_id';
            $params[':inst_id'] = (int)$filters['institucion_id'];
        }

        if (!empty($filters['rol_id'])) {
            $where[] = 'u.rol_id = :rol_id';
            $params[':rol_id'] = (int)$filters['rol_id'];
        }

        if (isset($filters['estado']) && $filters['estado'] !== '') {
            $where[] = 'u.estado = :estado';
            $params[':estado'] = (int)$filters['estado'];
        }

        $whereSql = implode(' AND ', $where);

        $countStmt = $this->db->prepare("SELECT COUNT(*) FROM Usuarios u WHERE {$whereSql}");
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();

        $totalPages = max(1, (int)ceil($total / $perPage));
        $page = max(1, min($page, $totalPages));
        $offset = ($page - 1) * $perPage;

        $sql = "
            SELECT u.*,
                   r.nombre_rol,
                   i.nombre AS institucion_nombre,
                   (SELECT COUNT(*) FROM Docente_Unidad du WHERE du.usuario_id = u.id) AS total_asignaciones,
                   (SELECT COUNT(*) FROM Auditoria_Logs al WHERE al.usuario_id = u.id) AS total_logs
            FROM Usuarios u
            INNER JOIN Roles r ON u.rol_id = r.id
            INNER JOIN Instituciones i ON u.institucion_id = i.id
            WHERE {$whereSql}
            ORDER BY u.id ASC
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

    public function existsEmail(string $email, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM Usuarios WHERE email = :email AND id != :id");
            $stmt->execute([':email' => $email, ':id' => $excludeId]);
        } else {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM Usuarios WHERE email = :email");
            $stmt->execute([':email' => $email]);
        }
        return (int)$stmt->fetchColumn() > 0;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO Usuarios (institucion_id, rol_id, nombre, email, password_hash, estado)
            VALUES (:institucion_id, :rol_id, :nombre, :email, :password_hash, :estado)
        ");
        $stmt->execute([
            ':institucion_id' => (int)$data['institucion_id'],
            ':rol_id'         => (int)$data['rol_id'],
            ':nombre'         => $data['nombre'],
            ':email'          => $data['email'],
            ':password_hash'  => password_hash($data['password'], PASSWORD_BCRYPT),
            ':estado'         => (int)$data['estado']
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        if (!empty($data['password'])) {
            $stmt = $this->db->prepare("
                UPDATE Usuarios
                SET institucion_id = :institucion_id,
                    rol_id = :rol_id,
                    nombre = :nombre,
                    email = :email,
                    password_hash = :password_hash,
                    estado = :estado
                WHERE id = :id
            ");
            $stmt->execute([
                ':institucion_id' => (int)$data['institucion_id'],
                ':rol_id'         => (int)$data['rol_id'],
                ':nombre'         => $data['nombre'],
                ':email'          => $data['email'],
                ':password_hash'  => password_hash($data['password'], PASSWORD_BCRYPT),
                ':estado'         => (int)$data['estado'],
                ':id'              => $id
            ]);
        } else {
            $stmt = $this->db->prepare("
                UPDATE Usuarios
                SET institucion_id = :institucion_id,
                    rol_id = :rol_id,
                    nombre = :nombre,
                    email = :email,
                    estado = :estado
                WHERE id = :id
            ");
            $stmt->execute([
                ':institucion_id' => (int)$data['institucion_id'],
                ':rol_id'         => (int)$data['rol_id'],
                ':nombre'         => $data['nombre'],
                ':email'          => $data['email'],
                ':estado'         => (int)$data['estado'],
                ':id'              => $id
            ]);
        }
    }

    /**
     * Soft Delete (HU-05 Escenario 2, RN-01): Baja o reactivación lógica preservando el historial académico
     */
    public function toggleEstado(int $id, int $nuevoEstado): void
    {
        $stmt = $this->db->prepare("UPDATE Usuarios SET estado = :estado WHERE id = :id");
        $stmt->execute([':estado' => $nuevoEstado, ':id' => $id]);
    }
}
