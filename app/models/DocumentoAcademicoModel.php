<?php
declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;

/**
 * DocumentoAcademicoModel — Sprint 3 (T3.3: HU-08 y HU-09) y Sprint 4 (HU-10 y HU-11)
 * Gestiona Sílabos, Sesiones de Aprendizaje e Instrumentos de Evaluación en MySQL 8.0,
 * incluyendo control de versiones, trazabilidad curricular (documento_padre_id) y estados.
 */
class DocumentoAcademicoModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Lista las Unidades Didácticas asignadas a un docente (o todas las de la institución si es Administrador)
     * para los selectores de Sílabo (HU-08 RN-03) y Sesión (HU-09 RN-02).
     */
    public function getAssignedUnitsForUser(int $userId, string $rol, int $institucionId): array
    {
        $whereUser = ($rol === 'Administrador' || $rol === 'Director')
            ? 'pe.institucion_id = :inst_id'
            : 'du.usuario_id = :user_id AND pe.institucion_id = :inst_id';

        $sql = "SELECT
                    du.id AS docente_unidad_id,
                    du.usuario_id,
                    du.unidad_id,
                    du.semestre,
                    du.semestre_cerrado,
                    u.nombre AS docente_nombre,
                    pe.id AS programa_id,
                    pe.nombre_programa,
                    pe.codigo_cnof,
                    ud.nombre AS unidad_nombre,
                    ud.modulo_formativo,
                    ud.periodo_academico,
                    ud.creditos,
                    ud.horas,
                    ud.horas_teoricas,
                    ud.horas_practicas,
                    ud.unidad_competencia,
                    ud.capacidad_ud,
                    ud.sumilla_base,
                    (SELECT da.id FROM Documentos_Academicos da
                     WHERE da.docente_unidad_id = du.id AND da.tipo = 'Silabo' AND da.estado = 'Aprobado' AND da.activo = 1
                     ORDER BY da.id DESC LIMIT 1) AS silabo_aprobado_id
                FROM Docente_Unidad du
                INNER JOIN Usuarios u ON du.usuario_id = u.id
                INNER JOIN Unidades_Didacticas ud ON du.unidad_id = ud.id
                INNER JOIN Programas_Estudio pe ON ud.programa_id = pe.id
                WHERE {$whereUser} AND du.estado = 1 AND ud.estado = 1
                ORDER BY pe.nombre_programa ASC, ud.periodo_academico ASC, ud.nombre ASC";

        $stmt = $this->db->prepare($sql);
        $params = [':inst_id' => $institucionId];
        if ($rol !== 'Administrador' && $rol !== 'Director') {
            $params[':user_id'] = $userId;
        }
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Verifica si el usuario tiene permiso sobre un docente_unidad_id específico (HU-08 RN-03)
     */
    public function verifyOwnership(int $docenteUnidadId, int $userId, string $rol, int $institucionId): bool
    {
        $units = $this->getAssignedUnitsForUser($userId, $rol, $institucionId);
        foreach ($units as $u) {
            if ((int)$u['docente_unidad_id'] === $docenteUnidadId) {
                return true;
            }
        }
        return false;
    }

    /**
     * Obtiene un documento académico por su ID junto con sus metadatos de unidad y programa
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT
                    da.*,
                    du.usuario_id,
                    du.unidad_id,
                    du.semestre,
                    du.semestre_cerrado,
                    u.nombre AS docente_nombre,
                    u.email AS docente_email,
                    i.nombre AS institucion_nombre,
                    i.ruc AS institucion_ruc,
                    pe.id AS programa_id,
                    pe.nombre_programa,
                    pe.codigo_cnof,
                    ud.nombre AS unidad_nombre,
                    ud.modulo_formativo,
                    ud.periodo_academico,
                    ud.creditos,
                    ud.horas,
                    ud.horas_teoricas,
                    ud.horas_practicas,
                    ud.unidad_competencia,
                    ud.capacidad_ud,
                    ud.sumilla_base,
                    il.codigo_indicador,
                    il.descripcion AS indicador_descripcion
                FROM Documentos_Academicos da
                INNER JOIN Docente_Unidad du ON da.docente_unidad_id = du.id
                INNER JOIN Usuarios u ON du.usuario_id = u.id
                INNER JOIN Instituciones i ON u.institucion_id = i.id
                INNER JOIN Unidades_Didacticas ud ON du.unidad_id = ud.id
                INNER JOIN Programas_Estudio pe ON ud.programa_id = pe.id
                LEFT JOIN Indicadores_Logro il ON da.indicador_id = il.id
                WHERE da.id = :id AND da.activo = 1
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        $row['contenido_decoded'] = json_decode((string)$row['contenido_json'], true) ?: [];
        return $row;
    }

    /**
     * Obtiene el documento más reciente de un tipo ('Silabo', 'Sesion', 'Rubrica') para un docente_unidad_id
     */
    public function getLatestByDocenteUnidad(int $docenteUnidadId, string $tipo, ?int $indicadorId = null): ?array
    {
        $sql = "SELECT id FROM Documentos_Academicos
                WHERE docente_unidad_id = :du_id AND tipo = :tipo AND activo = 1";
        $params = [
            ':du_id' => $docenteUnidadId,
            ':tipo'  => $tipo,
        ];
        if ($indicadorId !== null && $indicadorId > 0) {
            $sql .= " AND indicador_id = :ind_id";
            $params[':ind_id'] = $indicadorId;
        }
        $sql .= " ORDER BY id DESC LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return $row ? $this->findById((int)$row['id']) : null;
    }

    /**
     * Obtiene el Sílabo Aprobado para una unidad didáctica asignada (Requisito de HU-09 RN-02)
     */
    public function getApprovedSilabo(int $docenteUnidadId): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT id FROM Documentos_Academicos
             WHERE docente_unidad_id = :du_id AND tipo = 'Silabo' AND estado = 'Aprobado' AND activo = 1
             ORDER BY id DESC LIMIT 1"
        );
        $stmt->execute([':du_id' => $docenteUnidadId]);
        $row = $stmt->fetch();
        return $row ? $this->findById((int)$row['id']) : null;
    }

    /**
     * Lista el Historial de Versiones de un tipo de documento para una unidad asignada (Mockups 14.6 y 14.8)
     */
    public function getVersionHistory(int $docenteUnidadId, string $tipo): array
    {
        $stmt = $this->db->prepare(
            "SELECT da.*, il.codigo_indicador, il.descripcion AS indicador_descripcion
             FROM Documentos_Academicos da
             LEFT JOIN Indicadores_Logro il ON da.indicador_id = il.id
             WHERE da.docente_unidad_id = :du_id AND da.tipo = :tipo AND da.activo = 1
             ORDER BY da.id DESC
             LIMIT " . ITEMS_PER_PAGE
        );
        $stmt->execute([
            ':du_id' => $docenteUnidadId,
            ':tipo'  => $tipo,
        ]);
        return $stmt->fetchAll();
    }

    /**
     * Lista los Indicadores de Logro oficiales registrados en MySQL para una Unidad Didáctica
     */
    public function getOfficialIndicatorsByUnidad(int $unidadId): array
    {
        $stmt = $this->db->prepare(
            "SELECT id, unidad_id, codigo_indicador, descripcion, contenidos_asociados, semanas_sugeridas
             FROM Indicadores_Logro
             WHERE unidad_id = :uid AND estado = 1
             ORDER BY codigo_indicador ASC"
        );
        $stmt->execute([':uid' => $unidadId]);
        return $stmt->fetchAll();
    }

    /**
     * Calcula el siguiente código correlativo y número de versión para un documento
     */
    public function generateNextCodeAndVersion(int $docenteUnidadId, string $tipo): array
    {
        $prefixMap = [
            'Silabo'  => 'SIL',
            'Sesion'  => 'SA',
            'Rubrica' => 'EV',
        ];
        $prefix = $prefixMap[$tipo] ?? 'DOC';

        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM Documentos_Academicos WHERE docente_unidad_id = :du_id AND tipo = :tipo"
        );
        $stmt->execute([':du_id' => $docenteUnidadId, ':tipo' => $tipo]);
        $count = (int)$stmt->fetchColumn();

        $nextNum = $count + 1;
        $version = 'v1.' . $count;
        $code = sprintf('%s-%s-%02d-%03d', $prefix, date('Y'), $docenteUnidadId, $nextNum);

        return [
            'codigo_documento' => $code,
            'version'          => $version,
        ];
    }

    /**
     * Crea un nuevo registro de Documento Académico (Borrador o Aprobado)
     */
    public function create(array $data): int
    {
        $meta = $this->generateNextCodeAndVersion((int)$data['docente_unidad_id'], (string)$data['tipo']);

        $sql = "INSERT INTO Documentos_Academicos
                (docente_unidad_id, documento_padre_id, indicador_id, codigo_documento, tipo, subtipo_instrumento,
                 version, duracion_minutos, puntaje_total, latencia_ia_segundos, contenido_json, estado, fecha_aprobacion, activo)
                VALUES
                (:du_id, :padre_id, :ind_id, :codigo, :tipo, :subtipo,
                 :version, :duracion, :puntaje, :latencia, :json, :estado, :fecha_aprobacion, 1)";

        $estado = $data['estado'] ?? 'Borrador';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':du_id'            => (int)$data['docente_unidad_id'],
            ':padre_id'         => !empty($data['documento_padre_id']) ? (int)$data['documento_padre_id'] : null,
            ':ind_id'           => !empty($data['indicador_id']) ? (int)$data['indicador_id'] : null,
            ':codigo'           => $data['codigo_documento'] ?? $meta['codigo_documento'],
            ':tipo'             => $data['tipo'],
            ':subtipo'          => $data['subtipo_instrumento'] ?? 'No_Aplica',
            ':version'          => $data['version'] ?? $meta['version'],
            ':duracion'         => isset($data['duracion_minutos']) ? (int)$data['duracion_minutos'] : null,
            ':puntaje'          => isset($data['puntaje_total']) ? (int)$data['puntaje_total'] : null,
            ':latencia'         => isset($data['latencia_ia_segundos']) ? (float)$data['latencia_ia_segundos'] : null,
            ':json'             => is_string($data['contenido_json'])
                ? $data['contenido_json']
                : json_encode($data['contenido_json'], JSON_UNESCAPED_UNICODE),
            ':estado'           => $estado,
            ':fecha_aprobacion' => $estado === 'Aprobado' ? date('Y-m-d H:i:s') : null,
        ]);

        return (int)$this->db->lastInsertId();
    }

    /**
     * Actualiza el contenido JSON y/o estado de un Documento Académico existente
     */
    public function updateContent(int $id, array $contenido, ?string $nuevoEstado = null, ?int $duracionMinutos = null): bool
    {
        $current = $this->findById($id);
        if (!$current) {
            return false;
        }

        // Incrementar sub-versión menor al guardar cambios manuales (ej. v1.0 -> v1.1)
        $verParts = explode('.', ltrim((string)$current['version'], 'v'));
        $major = (int)($verParts[0] ?? 1);
        $minor = (int)($verParts[1] ?? 0) + 1;
        $newVersion = "v{$major}.{$minor}";

        $estadoFinal = $nuevoEstado ?? $current['estado'];
        $fechaAprob = ($estadoFinal === 'Aprobado' && empty($current['fecha_aprobacion']))
            ? date('Y-m-d H:i:s')
            : $current['fecha_aprobacion'];

        $sql = "UPDATE Documentos_Academicos
                SET contenido_json = :json,
                    version = :version,
                    estado = :estado,
                    duracion_minutos = :duracion,
                    fecha_aprobacion = :fecha_aprob
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':json'       => json_encode($contenido, JSON_UNESCAPED_UNICODE),
            ':version'    => $newVersion,
            ':estado'     => $estadoFinal,
            ':duracion'   => $duracionMinutos !== null ? $duracionMinutos : $current['duracion_minutos'],
            ':fecha_aprob'=> $fechaAprob,
            ':id'         => $id,
        ]);
    }

    /**
     * Marca un documento como 'Aprobado' (HU-08 / HU-09 RN-04)
     */
    public function approve(int $id): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE Documentos_Academicos
             SET estado = 'Aprobado', fecha_aprobacion = CURRENT_TIMESTAMP
             WHERE id = :id AND activo = 1"
        );
        return $stmt->execute([':id' => $id]);
    }
}
