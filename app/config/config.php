<?php
declare(strict_types=1);

// Configurar zona horaria oficial
date_default_timezone_set('America/Lima');

// Iniciar sesión segura si no está activa
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

// Detectar ruta base automáticamente (soporta Docker en :8080/ y XAMPP en /SOCI/)
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
$baseUrl = ($scriptDir === '/' || $scriptDir === '.') ? '' : rtrim($scriptDir, '/');

define('BASE_URL', $baseUrl);
define('ROOT_PATH', dirname(__DIR__, 2));
define('APP_PATH', ROOT_PATH . '/app');
define('BACKUP_PATH', ROOT_PATH . '/database/backups');

// Credenciales de Base de Datos (prioriza variables de entorno de Docker, con fallback a XAMPP local)
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'soci_db');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
define('DB_CHARSET', 'utf8mb4');

// Configuración del Motor IA (Multi-proveedor + Simulador RAG)
define('LLM_PROVIDER', getenv('LLM_PROVIDER') ?: 'simulator'); // 'openai', 'gemini', 'anthropic', 'simulator'
define('OPENAI_API_KEY', getenv('OPENAI_API_KEY') ?: '');
define('GEMINI_API_KEY', getenv('GEMINI_API_KEY') ?: '');
define('ANTHROPIC_API_KEY', getenv('ANTHROPIC_API_KEY') ?: '');

// Paginación obligatoria según Design System (Sección 5.5: máx. 15 registros por vista)
define('ITEMS_PER_PAGE', 15);

/**
 * Helper global para construir URLs internas respetando BASE_URL
 */
function url(string $path = ''): string
{
    $cleanPath = '/' . ltrim($path, '/');
    return BASE_URL . ($cleanPath === '/' ? '/' : $cleanPath);
}

/**
 * Helper global para sanitizar salida HTML (Prevención XSS - Sección 14.10)
 */
function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Helper para obtener la dirección IP real del cliente
 */
function client_ip(): string
{
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        return trim($ips[0]);
    }
    return $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
}
