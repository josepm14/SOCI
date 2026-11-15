<?php
declare(strict_types=1);

/**
 * Script CLI para ejecución programada de Backups Automáticos (HU-03 RN-01: Semanal a las 02:00 AM)
 * Ejemplo de entrada Cron: 0 2 * * 0 /usr/local/bin/php /var/www/html/cli/cron_backup.php
 */

require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/config/Database.php';
require_once dirname(__DIR__) . '/app/core/AuditLogger.php';
require_once dirname(__DIR__) . '/app/services/BackupService.php';

use App\Services\BackupService;

try {
    $service = new BackupService();
    $result = $service->generateBackup('Automatico', null);
    echo "[OK] Backup automático generado exitosamente: {$result['nombre_archivo']} ({$result['tamano_kb']} KB)\n";
    exit(0);
} catch (Throwable $e) {
    fwrite(STDERR, "[ERROR] Falló el backup automático: " . $e->getMessage() . "\n");
    exit(1);
}
