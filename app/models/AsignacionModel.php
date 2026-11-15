<?php
declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;

class AsignacionModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Obtiene los docentes activos de una institución para el panel "Docentes Disponibles" (UI 14.4 / HU-07 RN-02)
     */
    public function getDocentesDisponibles(?int $institucionId, string $search = ''): array
    {
        $where = ["r.nombre_rol = 'Docente'"];
        $params = [];

        if ($institucionId !== null) {
            $where[] = 'u.institucion_id = :inst_id';
            $params[':inst_id'] = $institucionId;
        }

        if ($search !== '') {
            $where[] = '(u.nombre LIKE :s1 OR u.email LIKE :s2)';
            $params[':s1'] = "%{$search}%";
            $params[':s2'] = "%{$search}%";
        }

        $whereSql = implode(' AND ', $where);

        $stmt = $this->db->prepare("
            SELECT u.id, u.nombre, u.email, u.estado, i.nombre AS institucion_nombre
            FROM Usuarios u
            INNER JOIN Roles r ON u.rol_id = r.id
            INNER JOIN Instituciones i ON u.institucion_id = i.id
            WHERE {$whereSql}
            ORDER BY u.estado DESC, u.nombre ASC
        ");
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Obtiene las asignaciones agrupadas por Docente y Programa de Estudio con sus chips de Unidades Didácticas (UI 14.4)
     */
    public function getAsignacionesAgrupadas(?int $institucionId = null, ?int $programaId = null, ?int $docenteId = null): array
    {
        $where = ['du.estado = 1'];
        $params = [];

        if ($institucionId !== null) {
            $where[] = 'u.institucion_id = :inst_id';
            $params[':inst_id'] = $institucionId;
        }
        if ($programaId !== null && $programaId > 0) {
            $where[] = 'p.id = :prog_id';
            $params[':prog_id'] = $programaId;
        }
        if ($docenteId !== null && $docenteId > 0) {
            $where[] = 'u.id = :doc_id';
            $params[':doc_id'] = $docenteId;
        }

        $whereSql = implode(' AND ', $where);

        $stmt = $this->db->prepare("
            SELECT du.id AS asignacion_id,
                   du.usuario_id,
                   du.unidad_id,
                   du.semestre,
                   du.semestre_cerrado,
                   u.nombre AS docente_nombre,
                   u.email AS docente_email,
                   p.id AS programa_id,
                   p.nombre_programa,
                   p.codigo_cnof,
                   ud.nombre AS unidad_nombre,
                   ud.creditos,
                   ud.horas,
                   (SELECT COUNT(*) FROM Documentos_Academicos da WHERE da.docente_unidad_id = du.id AND da.estado = 'Aprobado' AND da.activo = 1) AS docs_aprobados
            FROM Docente_Unidad du
            INNER JOIN Usuarios u ON du.usuario_id = u.id
            INNER JOIN Unidades_Didacticas ud ON du.unidad_id = ud.id
            INNER JOIN Programas_Estudio p ON ud.programa_id = p.id
            WHERE {$whereSql}
            ORDER BY u.nombre ASC, p.nombre_programa ASC, ud.nombre ASC
        ");
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        // Agrupar por Docente + Programa + Semestre tal como muestra el Mockup 14.4
        $grouped = [];
        foreach ($rows as $r) {
            $key = $r['usuario_id'] . '_' . $r['programa_id'] . '_' . $r['semestre'];
            if (!isset($grouped[$key])) {
                $grouped[$key] = [
                    'usuario_id'      => (int)$r['usuario_id'],
                    'docente_nombre'  => $r['docente_nombre'],
                    'docente_email'   => $r['docente_email'],
                    'programa_id'     => (int)$r['programa_id'],
                    'nombre_programa' => $r['nombre_programa'],
                    'semestre'        => $r['semestre'],
                    'unidades'        => []
                ];
            }
            $grouped[$key]['unidades'][] = [
                'asignacion_id'  => (int)$r['asignacion_id'],
                'unidad_id'      => (int)$r['unidad_id'],
                'unidad_nombre'  => $r['unidad_nombre'],
                'creditos'       => (int)$r['creditos'],
                'horas'          => (int)$r['horas'],
                'docs_aprobados' => (int)$r['docs_aprobados']
            ];
        }

        return array_values($grouped);
    }

    /**
     * Verifica si ya existe la asignación (HU-07 RN-03: evitar duplicidad usuario_id + unidad_id + semestre)
     */
    public function existsAsignacion(int $usuarioId, int $unidadId, string $semestre): ?array
    {
        $stmt = $this->db->prepare("
            SELECT id, estado FROM Docente_Unidad
            WHERE usuario_id = :uid AND unidad_id = :unid AND semestre = :sem
            LIMIT 1
        ");
        $stmt->execute([
            ':uid'  => $usuarioId,
            ':unid' => $unidadId,
            ':sem'  => $semestre
        ]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Crea o reactiva la asignación Docente -> Unidad Didáctica (HU-07 Escenario 1)
     */
    public function asignar(int $usuarioId, int $unidadId, string $semestre): int
    {
        $existing = $this->existsAsignacion($usuarioId, $unidadId, $semestre);
        if ($existing) {
            if ((int)$existing['estado'] === 0) {
                $upd = $this->db->prepare("UPDATE Docente_Unidad SET estado = 1 WHERE id = :id");
                $upd->execute([':id' => $existing['id']]);
                return (int)$existing['id'];
            }
            return 0; // Ya existe activa
        }

        $stmt = $this->db->prepare("
            INSERT INTO Docente_Unidad (usuario_id, unidad_id, semestre, semestre_cerrado, estado)
            VALUES (:uid, :unid, :sem, 0, 1)
        ");
        $stmt->execute([
            ':uid'  => $usuarioId,
            ':unid' => $unidadId,
            ':sem'  => $semestre
        ]);
        return (int)$this->db->lastInsertId();
    }

    /**
     * Obtiene una asignación por ID verificando si tiene documentos aprobados (HU-07 Escenario 3)
     */
    public function findById(int $asignacionId): ?array
    {
        $stmt = $this->db->prepare("
            SELECT du.*,
                   u.nombre AS docente_nombre,
                   u.institucion_id,
                   ud.nombre AS unidad_nombre,
                   (SELECT COUNT(*) FROM Documentos_Academicos da WHERE da.docente_unidad_id = du.id AND da.estado = 'Aprobado' AND da.activo = 1) AS docs_aprobados
            FROM Docente_Unidad du
            INNER JOIN Usuarios u ON du.usuario_id = u.id
            INNER JOIN Unidades_Didacticas ud ON du.unidad_id = ud.id
            WHERE du.id = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => $asignacionId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Desactiva (Soft Delete) una asignación si no posee documentos aprobados (HU-07 Escenario 3 y HU-05 RN-01)
     */
    public function desactivarAsignacion(int $asignacionId): void
    {
        $stmt = $this->db->prepare("UPDATE Docente_Unidad SET estado = 0 WHERE id = :id");
        $stmt->execute([':id' => $asignacionId]);
    }
}
