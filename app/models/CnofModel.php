<?php
declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;
use RuntimeException;
use Throwable;

class CnofModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Lista los Programas de Estudio de una institución (o todos si $institucionId es null)
     */
    public function getProgramas(?int $institucionId = null): array
    {
        $where = $institucionId !== null ? 'WHERE p.institucion_id = :inst_id AND p.estado = 1' : 'WHERE p.estado = 1';
        $sql = "
            SELECT p.*,
                   i.nombre AS institucion_nombre,
                   (SELECT COUNT(*) FROM Unidades_Didacticas ud WHERE ud.programa_id = p.id AND ud.estado = 1) AS total_unidades
            FROM Programas_Estudio p
            INNER JOIN Instituciones i ON p.institucion_id = i.id
            {$where}
            ORDER BY p.nombre_programa ASC
        ";
        $stmt = $this->db->prepare($sql);
        if ($institucionId !== null) {
            $stmt->bindValue(':inst_id', $institucionId, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Lista las Unidades Didácticas con sus Indicadores de Logro oficiales (HU-06)
     */
    public function getUnidadesConIndicadores(?int $institucionId = null, ?int $programaId = null): array
    {
        $where = ['ud.estado = 1', 'p.estado = 1'];
        $params = [];

        if ($institucionId !== null) {
            $where[] = 'p.institucion_id = :inst_id';
            $params[':inst_id'] = $institucionId;
        }
        if ($programaId !== null && $programaId > 0) {
            $where[] = 'ud.programa_id = :prog_id';
            $params[':prog_id'] = $programaId;
        }

        $whereSql = implode(' AND ', $where);

        $stmt = $this->db->prepare("
            SELECT ud.*,
                   p.nombre_programa,
                   p.codigo_cnof,
                   p.institucion_id
            FROM Unidades_Didacticas ud
            INNER JOIN Programas_Estudio p ON ud.programa_id = p.id
            WHERE {$whereSql}
            ORDER BY p.nombre_programa ASC, ud.periodo_academico ASC, ud.nombre ASC
        ");
        $stmt->execute($params);
        $unidades = $stmt->fetchAll();

        $stmtInd = $this->db->prepare("
            SELECT id, codigo_indicador, descripcion, contenidos_asociados, semanas_sugeridas
            FROM Indicadores_Logro
            WHERE unidad_id = :uid AND estado = 1
            ORDER BY codigo_indicador ASC
        ");

        foreach ($unidades as &$ud) {
            $stmtInd->execute([':uid' => $ud['id']]);
            $ud['indicadores'] = $stmtInd->fetchAll();
        }

        return $unidades;
    }

    /**
     * Obtiene el Historial de Cargas CNOF paginado (máx. 15 registros - UI 14.3 y Design System 5.5)
     */
    public function getHistorialCargasPaginated(?int $institucionId, int $page = 1, int $perPage = ITEMS_PER_PAGE): array
    {
        $where = $institucionId !== null ? 'WHERE h.institucion_id = :inst_id' : '';
        $params = $institucionId !== null ? [':inst_id' => $institucionId] : [];

        $countStmt = $this->db->prepare("SELECT COUNT(*) FROM Historial_Cargas_CNOF h {$where}");
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();

        $totalPages = max(1, (int)ceil($total / $perPage));
        $page = max(1, min($page, $totalPages));
        $offset = ($page - 1) * $perPage;

        $stmt = $this->db->prepare("
            SELECT h.*,
                   u.nombre AS usuario_nombre,
                   u.email AS usuario_email
            FROM Historial_Cargas_CNOF h
            INNER JOIN Usuarios u ON h.usuario_id = u.id
            {$where}
            ORDER BY h.fecha_carga DESC, h.id DESC
            LIMIT :limit OFFSET :offset
        ");
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v, PDO::PARAM_INT);
        }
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
     * Registra un evento en Historial_Cargas_CNOF
     */
    public function registrarHistorialCarga(int $institucionId, int $usuarioId, string $archivo, string $formato, string $estado, string $observaciones): void
    {
        $stmt = $this->db->prepare("
            INSERT INTO Historial_Cargas_CNOF (institucion_id, usuario_id, nombre_archivo, formato, estado, observaciones, fecha_carga)
            VALUES (:institucion_id, :usuario_id, :nombre_archivo, :formato, :estado, :observaciones, NOW())
        ");
        $stmt->execute([
            ':institucion_id' => $institucionId,
            ':usuario_id'     => $usuarioId,
            ':nombre_archivo' => $archivo,
            ':formato'        => $formato,
            ':estado'         => $estado,
            ':observaciones'  => mb_substr($observaciones, 0, 255)
        ]);
    }

    /**
     * Procesa e importa transaccionalmente filas validadas del CNOF (CSV o JSON - HU-06 Escenario 1)
     */
    public function importCnofRows(int $institucionId, array $rows): array
    {
        $programasUpserted = 0;
        $unidadesUpserted = 0;
        $indicadoresUpserted = 0;

        $this->db->beginTransaction();
        try {
            foreach ($rows as $idx => $row) {
                $codigoCnof     = trim((string)($row['codigo_cnof'] ?? ''));
                $nombrePrograma = trim((string)($row['nombre_programa'] ?? ''));
                $unidadNombre   = trim((string)($row['unidad_didactica'] ?? ''));
                $creditos       = (int)($row['creditos'] ?? 0);
                $horas          = (int)($row['horas'] ?? 0);
                $horasTeoricas  = (int)($row['horas_teoricas'] ?? (int)round($horas * 0.4));
                $horasPracticas = (int)($row['horas_practicas'] ?? ($horas - $horasTeoricas));
                $competencia    = trim((string)($row['unidad_competencia'] ?? ''));
                $capacidad      = trim((string)($row['capacidad'] ?? $competencia));
                $codIndicador   = trim((string)($row['codigo_indicador'] ?? 'IL-01'));
                $descIndicador  = trim((string)($row['indicador_logro'] ?? ''));
                $contenidosRaw  = $row['contenidos'] ?? '';
                $biblioRaw      = $row['bibliografia'] ?? '';

                if ($codigoCnof === '' || $nombrePrograma === '' || $unidadNombre === '' || $creditos <= 0 || $horas <= 0 || $descIndicador === '') {
                    throw new RuntimeException("Estructura de archivo inválida en la fila #" . ($idx + 1) . ".");
                }

                // 1. Upsert Programa de Estudio (RN-02: codigo_cnof UNIQUE)
                $stmtProg = $this->db->prepare("SELECT id FROM Programas_Estudio WHERE codigo_cnof = :cnof LIMIT 1");
                $stmtProg->execute([':cnof' => $codigoCnof]);
                $programaId = (int)$stmtProg->fetchColumn();

                if ($programaId === 0) {
                    $insProg = $this->db->prepare("
                        INSERT INTO Programas_Estudio (institucion_id, nombre_programa, codigo_cnof, unidad_competencia_general, estado)
                        VALUES (:inst_id, :nombre, :cnof, :comp, 1)
                    ");
                    $insProg->execute([
                        ':inst_id' => $institucionId,
                        ':nombre'  => $nombrePrograma,
                        ':cnof'    => $codigoCnof,
                        ':comp'    => $competencia
                    ]);
                    $programaId = (int)$this->db->lastInsertId();
                    $programasUpserted++;
                }

                // Formatear contenidos y bibliografía como JSON válido
                $contenidosArr = is_array($contenidosRaw)
                    ? $contenidosRaw
                    : array_values(array_filter(array_map('trim', explode('|', (string)$contenidosRaw))));
                if (empty($contenidosArr)) {
                    $contenidosArr = ['Contenidos oficiales según plan de estudios CNOF'];
                }

                $biblioArr = is_array($biblioRaw)
                    ? $biblioRaw
                    : array_values(array_filter(array_map('trim', explode('|', (string)$biblioRaw))));
                if (empty($biblioArr)) {
                    $biblioArr = ['MINEDU (2022). Catálogo Nacional de la Oferta Formativa (CNOF).'];
                }

                // 2. Upsert Unidad Didáctica
                $stmtUd = $this->db->prepare("
                    SELECT id FROM Unidades_Didacticas
                    WHERE programa_id = :prog_id AND LOWER(nombre) = LOWER(:nombre)
                    LIMIT 1
                ");
                $stmtUd->execute([':prog_id' => $programaId, ':nombre' => $unidadNombre]);
                $unidadId = (int)$stmtUd->fetchColumn();

                $transversalesJson = json_encode(['Trabajo en equipo', 'Comunicación efectiva', 'Ética profesional', 'Pensamiento crítico'], JSON_UNESCAPED_UNICODE);
                $biblioJson = json_encode($biblioArr, JSON_UNESCAPED_UNICODE);

                if ($unidadId === 0) {
                    $insUd = $this->db->prepare("
                        INSERT INTO Unidades_Didacticas
                        (programa_id, nombre, modulo_formativo, periodo_academico, creditos, horas, horas_teoricas, horas_practicas, unidad_competencia, capacidad_ud, sumilla_base, competencias_transversales, bibliografia_oficial, estado)
                        VALUES
                        (:prog_id, :nombre, :modulo, :periodo, :creditos, :horas, :ht, :hp, :comp, :cap, :sumilla, :trans, :biblio, 1)
                    ");
                    $insUd->execute([
                        ':prog_id'  => $programaId,
                        ':nombre'   => $unidadNombre,
                        ':modulo'   => $row['modulo_formativo'] ?? 'Módulo Formativo CNOF',
                        ':periodo'  => $row['periodo_academico'] ?? 'I',
                        ':creditos' => $creditos,
                        ':horas'    => $horas,
                        ':ht'       => $horasTeoricas,
                        ':hp'       => $horasPracticas,
                        ':comp'     => $competencia,
                        ':cap'      => $capacidad,
                        ':sumilla'  => "Unidad didáctica de naturaleza teórico-práctica alineada al CNOF ({$codigoCnof}): {$capacidad}",
                        ':trans'    => $transversalesJson,
                        ':biblio'   => $biblioJson
                    ]);
                    $unidadId = (int)$this->db->lastInsertId();
                    $unidadesUpserted++;
                } else {
                    $updUd = $this->db->prepare("
                        UPDATE Unidades_Didacticas
                        SET creditos = :creditos,
                            horas = :horas,
                            horas_teoricas = :ht,
                            horas_practicas = :hp,
                            unidad_competencia = :comp,
                            capacidad_ud = :cap,
                            bibliografia_oficial = :biblio,
                            estado = 1
                        WHERE id = :id
                    ");
                    $updUd->execute([
                        ':creditos' => $creditos,
                        ':horas'    => $horas,
                        ':ht'       => $horasTeoricas,
                        ':hp'       => $horasPracticas,
                        ':comp'     => $competencia,
                        ':cap'      => $capacidad,
                        ':biblio'   => $biblioJson,
                        ':id'       => $unidadId
                    ]);
                }

                // 3. Upsert Indicador de Logro (Fuente de verdad del Parser Guardrail)
                $contenidosJson = json_encode($contenidosArr, JSON_UNESCAPED_UNICODE);
                $stmtInd = $this->db->prepare("
                    SELECT id FROM Indicadores_Logro
                    WHERE unidad_id = :uid AND codigo_indicador = :cod
                    LIMIT 1
                ");
                $stmtInd->execute([':uid' => $unidadId, ':cod' => $codIndicador]);
                $indId = (int)$stmtInd->fetchColumn();

                if ($indId === 0) {
                    $insInd = $this->db->prepare("
                        INSERT INTO Indicadores_Logro (unidad_id, codigo_indicador, descripcion, contenidos_asociados, semanas_sugeridas, estado)
                        VALUES (:uid, :cod, :desc, :cont, :sem, 1)
                    ");
                    $insInd->execute([
                        ':uid'  => $unidadId,
                        ':cod'  => $codIndicador,
                        ':desc' => $descIndicador,
                        ':cont' => $contenidosJson,
                        ':sem'  => $row['semanas_sugeridas'] ?? 'Semanas 1-8'
                    ]);
                    $indicadoresUpserted++;
                } else {
                    $updInd = $this->db->prepare("
                        UPDATE Indicadores_Logro
                        SET descripcion = :desc,
                            contenidos_asociados = :cont,
                            estado = 1
                        WHERE id = :id
                    ");
                    $updInd->execute([
                        ':desc' => $descIndicador,
                        ':cont' => $contenidosJson,
                        ':id'   => $indId
                    ]);
                    $indicadoresUpserted++;
                }
            }

            $this->db->commit();
            return [
                'programas'   => $programasUpserted,
                'unidades'    => $unidadesUpserted,
                'indicadores' => $indicadoresUpserted
            ];
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
