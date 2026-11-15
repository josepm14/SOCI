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

    /**
     * Verifica si el dominio del correo electrónico pertenece a una institución autorizada o formato educativo (.edu.pe)
     * Regla UI-01: Debe pertenecer al dominio institucional (ej. @iestptodaslasartes.edu.pe o @iestp.edu.pe)
     */
    public function isAuthorizedDomain(string $email): bool
    {
        // Validación Regex estricta de formato de correo electrónico institucional
        if (!preg_match('/^[a-zA-Z0-9._%+-]+@([a-zA-Z0-9.-]+\.[a-zA-Z]{2,})$/', $email, $matches)) {
            return false;
        }

        $domain = strtolower($matches[1]);

        // Dominios oficiales autorizados por defecto en la especificación
        $allowedDefaults = [
            'iestptodaslasartes.edu.pe',
            'iestp.edu.pe',
            'iestpabancay.edu.pe'
        ];

        if (in_array($domain, $allowedDefaults, true) || str_ends_with($domain, '.edu.pe')) {
            return true;
        }

        // Consultar dominios registrados en la tabla Instituciones
        $stmt = $this->db->prepare("
            SELECT COUNT(*) FROM Instituciones
            WHERE LOWER(dominio_correo) = :domain AND estado = 1
        ");
        $stmt->execute([':domain' => $domain]);
        return (int)$stmt->fetchColumn() > 0;
    }

    /**
     * Actualiza la fecha de último acceso tras un login exitoso
     */
    public function updateLastLogin(int $userId): void
    {
        $stmt = $this->db->prepare("UPDATE Usuarios SET ultimo_acceso = NOW() WHERE id = :id");
        $stmt->execute([':id' => $userId]);
    }

    /**
     * Obtiene lista de todos los usuarios para selectores de filtro (Módulo de Auditoría UI 14.2)
     */
    public function getAllForFilter(): array
    {
        $stmt = $this->db->query("
            SELECT id, nombre, email
            FROM Usuarios
            ORDER BY email ASC
        ");
        return $stmt->fetchAll();
    }
}
