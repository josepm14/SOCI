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

use App\Controllers\AsignacionController;
use App\Controllers\AuditoriaController;
use App\Controllers\AuthController;
use App\Controllers\BackupController;
use App\Controllers\CnofController;
use App\Controllers\DashboardController;
use App\Controllers\EvaluacionController;
use App\Controllers\InstitucionController;
use App\Controllers\RepositorioController;
use App\Controllers\SesionController;
use App\Controllers\SilaboController;
use App\Controllers\UsuarioCrudController;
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
// =========================================================================
$router->get('/admin/auditoria', [AuditoriaController::class, 'index'], ['Administrador']);
$router->get('/admin/auditoria/export', [AuditoriaController::class, 'export'], ['Administrador']);

$router->get('/admin/backups', [BackupController::class, 'index'], ['Administrador']);
$router->post('/admin/backups/generate', [BackupController::class, 'generate'], ['Administrador']);
$router->get('/admin/backups/download', [BackupController::class, 'download'], ['Administrador']);

// =========================================================================
// SPRINT 2: GESTIÓN DOCUMENTAL BASE, SUSCRIPCIONES B2B Y CNOF (HU-04 a HU-07)
// =========================================================================
// HU-04: Instituciones (IESTP) y Suscripciones Globales B2B
$router->get('/admin/instituciones', [InstitucionController::class, 'index'], ['Administrador']);
$router->post('/admin/instituciones/save', [InstitucionController::class, 'save'], ['Administrador']);
$router->post('/admin/instituciones/toggle', [InstitucionController::class, 'toggle'], ['Administrador']);

// HU-05: Administración de Usuarios y CRUDs Base con Soft Delete
$router->get('/admin/usuarios', [UsuarioCrudController::class, 'index'], ['Administrador']);
$router->post('/admin/usuarios/save', [UsuarioCrudController::class, 'save'], ['Administrador']);
$router->post('/admin/usuarios/toggle', [UsuarioCrudController::class, 'toggle'], ['Administrador']);

// HU-06: Carga de Programas de Estudio CNOF (Director/Admin cargan; Docente consulta en modo Solo Lectura RN-01)
$router->get('/director/cnof', [CnofController::class, 'index'], ['Administrador', 'Director', 'Docente']);
$router->post('/director/cnof/upload', [CnofController::class, 'upload'], ['Administrador', 'Director']);
$router->post('/director/cnof/save-manual', [CnofController::class, 'saveManual'], ['Administrador', 'Director']);
$router->get('/director/cnof/template', [CnofController::class, 'downloadTemplate'], ['Administrador', 'Director']);

// HU-07: Autorización de Docentes y Asignación de Unidades Didácticas
$router->get('/director/asignacion', [AsignacionController::class, 'index'], ['Administrador', 'Director']);
$router->post('/director/asignacion/store', [AsignacionController::class, 'store'], ['Administrador', 'Director']);
$router->post('/director/asignacion/toggle-docente', [AsignacionController::class, 'toggleDocente'], ['Administrador', 'Director']);
$router->post('/director/asignacion/remove', [AsignacionController::class, 'remove'], ['Administrador', 'Director']);

// =========================================================================
// SPRINT 3: MOTOR DE IA — CORE RAG, SÍLABO (HU-08) Y SESIONES (HU-09)
// =========================================================================
// HU-08: Generación Asistida y Edición de Sílabo Institucional
$router->get('/docente/silabo', [SilaboController::class, 'index'], ['Administrador', 'Director', 'Docente']);
$router->post('/docente/silabo/generate', [SilaboController::class, 'generate'], ['Administrador', 'Director', 'Docente']);
$router->post('/docente/silabo/save', [SilaboController::class, 'save'], ['Administrador', 'Director', 'Docente']);
$router->post('/docente/silabo/restore', [SilaboController::class, 'restore'], ['Administrador', 'Director', 'Docente']);
$router->get('/docente/silabo/export', [SilaboController::class, 'export'], ['Administrador', 'Director', 'Docente']);

// HU-09: Generación Asistida y Edición Modular de Sesión de Aprendizaje
$router->get('/docente/sesion', [SesionController::class, 'index'], ['Administrador', 'Director', 'Docente']);
$router->post('/docente/sesion/generate', [SesionController::class, 'generate'], ['Administrador', 'Director', 'Docente']);
$router->post('/docente/sesion/regenerate-block', [SesionController::class, 'regenerateBlock'], ['Administrador', 'Director', 'Docente']);
$router->post('/docente/sesion/save', [SesionController::class, 'save'], ['Administrador', 'Director', 'Docente']);
$router->get('/docente/sesion/export', [SesionController::class, 'export'], ['Administrador', 'Director', 'Docente']);

// =========================================================================
// SPRINT 4: INSTRUMENTOS VIGESIMALES (HU-10), EXPORTACIÓN Y REPOSITORIO (HU-11)
// =========================================================================
// HU-10: Generación Asistida de Instrumentos de Evaluación (Listas de Cotejo y Rúbricas Analíticas de 20 pts)
$router->get('/docente/evaluacion', [EvaluacionController::class, 'index'], ['Administrador', 'Director', 'Docente']);
$router->post('/docente/evaluacion/generate', [EvaluacionController::class, 'generate'], ['Administrador', 'Director', 'Docente']);
$router->post('/docente/evaluacion/save', [EvaluacionController::class, 'save'], ['Administrador', 'Director', 'Docente']);
$router->get('/docente/evaluacion/export', [EvaluacionController::class, 'export'], ['Administrador', 'Director', 'Docente']);

// HU-11: Repositorio Histórico de Sílabos, Sesiones e Instrumentos de Evaluación
$router->get('/repositorio', [RepositorioController::class, 'index'], ['Administrador', 'Director', 'Docente']);
$router->post('/repositorio/toggle-semestre', [RepositorioController::class, 'toggleSemestre'], ['Administrador', 'Director']);

$router->dispatch();
