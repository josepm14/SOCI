<?php
declare(strict_types=1);

namespace App\Services;

use App\Config\Database;
use App\Core\AuditLogger;
use PDO;
use RuntimeException;

class BackupService
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
        if (!is_dir(BACKUP_PATH)) {
            @mkdir(BACKUP_PATH, 0777, true);
            @chmod(BACKUP_PATH, 0777);
        }
    }

    /**
     * Genera un respaldo SQL completo de todas las tablas de soci_db preservando utf8mb4_unicode_ci (HU-03 RN-03)
     */
    public function generateBackup(string $tipo = 'Manual', ?int $usuarioId = null): array
    {
        $prefix = $tipo === 'Automatico' ? 'backup_soci_db_auto_' : 'backup_soci_db_manual_';
        $filename = $prefix . date('Ymd_His') . '.sql';
        $fullPath = BACKUP_PATH . '/' . $filename;
        $relativePath = 'database/backups/' . $filename;

        $sqlDump = $this->buildSqlDump($tipo);

        if (file_put_contents($fullPath, $sqlDump) === false) {
            throw new RuntimeException('No se pudo escribir el archivo de respaldo SQL en ' . $fullPath);
        }
        @chmod($fullPath, 0666);

        $sizeKb = round(filesize($fullPath) / 1024, 2);

        $stmt = $this->db->prepare("
            INSERT INTO Backups_Sistema (usuario_id, nombre_archivo, ruta_archivo, tamano_kb, tipo, estado, fecha_generacion)
            VALUES (:usuario_id, :nombre_archivo, :ruta_archivo, :tamano_kb, :tipo, 'Completado', NOW())
        ");
        $stmt->execute([
            ':usuario_id'     => $usuarioId,
            ':nombre_archivo' => $filename,
            ':ruta_archivo'   => $relativePath,
            ':tamano_kb'      => $sizeKb,
            ':tipo'           => $tipo
        ]);

        $backupId = (int)$this->db->lastInsertId();

        // Registrar en Auditoría (HU-02 / HU-03 Escenario 1 y 3)
        $logUserId = $usuarioId ?? 1;
        AuditLogger::log(
            $logUserId,
            'Sistema',
            'Generó backup SQL',
            "Respaldo {$tipo}: {$filename} ({$sizeKb} KB)"
        );

        return [
            'id'             => $backupId,
            'nombre_archivo' => $filename,
            'tamano_kb'      => $sizeKb,
            'tipo'           => $tipo
        ];
    }

    /**
     * Construye el volcado SQL nativo vía PDO (100% compatible con Docker y XAMPP sin depender de binarios externos)
     */
    private function buildSqlDump(string $tipo): string
    {
        $output = [];
        $output[] = "-- =====================================================================";
        $output[] = "-- BACKUP OFICIAL SISTEMA DE ORQUESTACIÓN CURRICULAR INTELIGENTE (SOCI)";
        $output[] = "-- BASE DE DATOS: " . DB_NAME . " (CHARSET: utf8mb4 / COLLATE: utf8mb4_unicode_ci)";
        $output[] = "-- TIPO DE RESPALDO: {$tipo}";
        $output[] = "-- FECHA DE GENERACIÓN: " . date('Y-m-d H:i:s');
        $output[] = "-- =====================================================================\n";
        $output[] = "SET NAMES utf8mb4;";
        $output[] = "SET FOREIGN_KEY_CHECKS = 0;\n";

        $tablesStmt = $this->db->query("SHOW TABLES");
        $tables = $tablesStmt->fetchAll(PDO::FETCH_COLUMN);

        foreach ($tables as $table) {
            $output[] = "-- ---------------------------------------------------------------------";
            $output[] = "-- Estructura de tabla para `{$table}`";
            $output[] = "-- ---------------------------------------------------------------------";
            $output[] = "DROP TABLE IF EXISTS `{$table}`;";

            $createStmt = $this->db->query("SHOW CREATE TABLE `{$table}`");
            $createRow = $createStmt->fetch(PDO::FETCH_NUM);
            $output[] = $createRow[1] . ";\n";

            $rowsStmt = $this->db->query("SELECT * FROM `{$table}`");
            $rows = $rowsStmt->fetchAll(PDO::FETCH_ASSOC);

            if (!empty($rows)) {
                $output[] = "-- Volcado de datos para la tabla `{$table}` (" . count($rows) . " registros)";
                $columns = array_map(fn($col) => "`{$col}`", array_keys($rows[0]));
                $colList = implode(', ', $columns);

                foreach ($rows as $row) {
                    $vals = [];
                    foreach ($row as $val) {
                        if ($val === null) {
                            $vals[] = 'NULL';
                        } else {
                            $vals[] = $this->db->quote((string)$val);
                        }
                    }
                    $output[] = "INSERT INTO `{$table}` ({$colList}) VALUES (" . implode(', ', $vals) . ");";
                }
                $output[] = "";
            }
        }

        $output[] = "SET FOREIGN_KEY_CHECKS = 1;";
        return implode("\n", $output) . "\n";
    }

    /**
     * Lista los backups paginados (máx. 15 registros por vista - Design System 5.5)
     */
    public function getBackupsPaginated(int $page = 1, int $perPage = ITEMS_PER_PAGE): array
    {
        $total = (int)$this->db->query("SELECT COUNT(*) FROM Backups_Sistema")->fetchColumn();
        $totalPages = max(1, (int)ceil($total / $perPage));
        $page = max(1, min($page, $totalPages));
        $offset = ($page - 1) * $perPage;

        $stmt = $this->db->prepare("
            SELECT b.*,
                   COALESCE(u.email, 'sistema.cron@iestp.edu.pe') AS ejecutado_por
            FROM Backups_Sistema b
            LEFT JOIN Usuarios u ON b.usuario_id = u.id
            ORDER BY b.fecha_generacion DESC, b.id DESC
            LIMIT :limit OFFSET :offset
        ");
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
     * Obtiene un registro de backup por ID y asegura que el archivo físico exista en disco
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM Backups_Sistema WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $backup = $stmt->fetch();

        if (!$backup) {
            return null;
        }

        $fullPath = BACKUP_PATH . '/' . basename($backup['nombre_archivo']);
        if (!file_exists($fullPath)) {
            // Si es el registro semilla inicial, generamos el archivo físico al vuelo para que siempre sea descargable
            $sqlDump = $this->buildSqlDump($backup['tipo']);
            file_put_contents($fullPath, $sqlDump);
        }

        $backup['full_path'] = $fullPath;
        return $backup;
    }
}
