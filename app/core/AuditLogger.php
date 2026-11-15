<?php
declare(strict_types=1);

namespace App\Core;

use App\Config\Database;
use Throwable;

class AuditLogger
{
    /**
     * Registra un evento inmutable en la tabla Auditoria_Logs (HU-02 Escenario 1, RN-01, RN-03)
     */
    public static function log(int $usuarioId, string $modulo, string $accion, string $detalle = ''): void
    {
        try {
            $db = Database::getConnection();
            $stmt = $db->prepare("
                INSERT INTO Auditoria_Logs (usuario_id, modulo, accion, detalle, ip_address, timestamp)
                VALUES (:usuario_id, :modulo, :accion, :detalle, :ip_address, NOW())
            ");
            $stmt->execute([
                ':usuario_id' => $usuarioId,
                ':modulo'     => mb_substr($modulo, 0, 50),
                ':accion'     => mb_substr($accion, 0, 255),
                ':detalle'    => mb_substr($detalle, 0, 255),
                ':ip_address' => client_ip()
            ]);
        } catch (Throwable $e) {
            error_log('Error al registrar en Auditoria_Logs: ' . $e->getMessage());
        }
    }
}
