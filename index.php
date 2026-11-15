<?php
declare(strict_types=1);

/**
 * Front Controller Principal — Sistema de Orquestación Curricular Inteligente (SOCI)
 * Arquitectura: PHP 8.2 Vanilla MVC + MySQL 8.0 + Motor RAG con Guardrail Determinista
 */

require_once __DIR__ . '/app/config/config.php';

// Autoloader PSR-4 ligero para las clases del espacio de nombres App\*
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $parts = explode('\\', $relativeClass);
    $className = array_pop($parts);
    $subDir = strtolower(implode('/', $parts));

    $file = APP_PATH . '/' . ($subDir ? $subDir . '/' : '') . $className . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

use App\Controllers\AuditoriaController;
use App\Controllers\AuthController;
use App\Controllers\BackupController;
use App\Controllers\DashboardController;
use App\Core\Router;

$router = new Router();

// =========================================================================
// RUTAS PÚBLICAS Y DE AUTENTICACIÓN RBAC (HU-01)
// =========================================================================
$router->get('/', [AuthController::class, 'showLogin']);
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/logout', [AuthController::class, 'logout']);

// =========================================================================
// DASHBOARD SEGÚN ROL (HU-01 Escenario 1: Administrador, Director, Docente)
// =========================================================================
$router->get('/dashboard', [DashboardController::class, 'index'], ['Administrador', 'Director', 'Docente']);

// =========================================================================
// SPRINT 1: MÓDULO DE AUDITORÍA DE LOGS (HU-02) Y BACKUPS SQL (HU-03)
// Acceso exclusivo restringido por RBAC al rol Administrador
// =========================================================================
$router->get('/admin/auditoria', [AuditoriaController::class, 'index'], ['Administrador']);
$router->get('/admin/auditoria/export', [AuditoriaController::class, 'export'], ['Administrador']);

$router->get('/admin/backups', [BackupController::class, 'index'], ['Administrador']);
$router->post('/admin/backups/generate', [BackupController::class, 'generate'], ['Administrador']);
$router->get('/admin/backups/download', [BackupController::class, 'download'], ['Administrador']);

$router->dispatch();
