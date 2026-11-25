<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\AuditLogger;
use App\Core\Controller;
use App\Models\CnofModel;
use App\Models\DocumentoAcademicoModel;

/**
 * Controlador del Repositorio Histórico de Sílabos, Sesiones e Instrumentos de Evaluación (HU-11)
 * Implementa filtrado multicriterio (Escenario 1), vista previa / exportación PDF (Escenario 2)
 * y protección de solo lectura para semestres cerrados (Escenario 3 y RN-01).
 */
class RepositorioController extends Controller
{
    public function index(): void
    {
        $user = $this->currentUser();
        $docModel = new DocumentoAcademicoModel();
        $cnofModel = new CnofModel();

        $institucionId = (int)$user['institucion_id'];
        $rol = (string)$user['rol'];
        $userId = (int)$user['id'];

        $filters = [
            'semestre'    => trim((string)($_GET['semestre'] ?? '')),
            'programa_id' => isset($_GET['programa_id']) && $_GET['programa_id'] !== '' ? (int)$_GET['programa_id'] : null,
            'unidad_id'   => isset($_GET['unidad_id']) && $_GET['unidad_id'] !== '' ? (int)$_GET['unidad_id'] : null,
            'tipo'        => trim((string)($_GET['tipo'] ?? '')),
            'estado'      => trim((string)($_GET['estado'] ?? '')),
        ];

        $page = max(1, (int)($_GET['page'] ?? 1));

        $repository = $docModel->getRepositoryDocuments($userId, $rol, $institucionId, $filters, $page);
        $semestres = $docModel->getDistinctSemestres($institucionId);
        $programas = $cnofModel->getProgramas($institucionId);
        $unidades = $docModel->getAssignedUnitsForUser($userId, $rol, $institucionId);

        $this->render('repositorio/index', [
            'title'       => 'Repositorio Histórico Institucional (HU-11) — SOCI',
            'activeMenu'  => 'repositorio',
            'filters'     => $filters,
            'semestres'   => $semestres,
            'programas'   => $programas,
            'unidades'    => $unidades,
            'items'       => $repository['items'],
            'totalItems'  => $repository['total_items'],
            'totalPages'  => $repository['total_pages'],
            'currentPage' => $repository['current_page'],
        ]);
    }

    /**
     * Cierra o reabre un semestre lectivo para activar la protección de Solo Lectura (HU-11 Escenario 3 y RN-01)
     */
    public function toggleSemestre(): void
    {
        $user = $this->currentUser();
        if (!in_array($user['rol'] ?? '', ['Administrador', 'Director'], true)) {
            $this->setFlash('error', 'Solo el Director o Administrador puede cerrar o reabrir un semestre académico.');
            $this->redirect('/repositorio');
        }

        $semestre = trim((string)($_POST['semestre'] ?? '2025-II'));
        $cerrado = (int)($_POST['semestre_cerrado'] ?? 1);

        $docModel = new DocumentoAcademicoModel();
        $docModel->toggleSemestreCerrado((int)$user['institucion_id'], $semestre, $cerrado);

        AuditLogger::log(
            (int)$user['id'],
            $cerrado ? 'Cerró semestre académico (Solo Lectura)' : 'Reabrió semestre académico',
            "Semestre: {$semestre} — Protección RN-01: " . ($cerrado ? 'ACTIVA' : 'INACTIVA'),
            'Académico'
        );

        $msg = $cerrado
            ? "Semestre {$semestre} marcado como CERRADO. Todos sus documentos pasan a modo estricto de Solo Lectura (HU-11 RN-01)."
            : "Semestre {$semestre} reabierto para edición académica.";

        $this->setFlash('success', $msg);
        $this->redirect('/repositorio');
    }
}
