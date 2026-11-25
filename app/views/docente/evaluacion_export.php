<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Instrumento de Evaluación — <?= e($doc['codigo_documento']) ?></title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10pt;
            line-height: 1.4;
            color: #0F172A;
            margin: 20px 30px;
        }
        .header-table {
            width: 100%;
            border-bottom: 2px solid #1D4ED8;
            padding-bottom: 8px;
            margin-bottom: 14px;
        }
        h1 {
            font-size: 13.5pt;
            text-align: center;
            margin: 8px 0 4px 0;
            text-transform: uppercase;
        }
        h2 {
            font-size: 10.5pt;
            background-color: #F1F5F9;
            border-left: 4px solid #1D4ED8;
            padding: 4px 10px;
            margin-top: 14px;
            margin-bottom: 8px;
            text-transform: uppercase;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            font-size: 9pt;
        }
        table.data-table th, table.data-table td {
            border: 1px solid #CBD5E1;
            padding: 5px 7px;
            vertical-align: middle;
            text-align: left;
        }
        table.data-table th {
            background-color: #E2E8F0;
            font-weight: bold;
        }
        .signatures {
            width: 100%;
            margin-top: 42px;
            text-align: center;
        }
        .no-print {
            margin-bottom: 15px;
            padding: 10px 14px;
            background: #EFF6FF;
            border: 1px solid #BFDBFE;
            border-radius: 6px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        @media print {
            .no-print { display: none !important; }
            body { margin: 10mm 12mm; }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <div>
            <strong>Vista Institucional de Impresión PDF — <?= e($doc['codigo_documento']) ?> (<?= e($doc['version']) ?>)</strong>
            <span style="margin-left: 10px; font-size: 9.5pt; color: #475569;">Escala Vigesimal: 20 puntos</span>
        </div>
        <button onclick="window.print()" style="background:#1D4ED8;color:#fff;border:none;padding:8px 16px;border-radius:4px;cursor:pointer;font-weight:bold;">
            Imprimir / Guardar como PDF
        </button>
    </div>

    <table class="header-table">
        <tr>
            <td>
                <strong>MINISTERIO DE EDUCACIÓN — EDUCACIÓN SUPERIOR TECNOLÓGICA</strong><br>
                <span style="font-size: 12.5pt; font-weight: bold; color: #1D4ED8;"><?= e($doc['institucion_nombre'] ?? 'IESTP Todas las Artes') ?></span><br>
                <span style="font-size: 8.5pt; color: #475569;">RUC: <?= e($doc['institucion_ruc'] ?? '20123456789') ?> | Evaluación por Competencias CNOF</span>
            </td>
            <td style="text-align: right; font-size: 9pt;">
                <strong>Código:</strong> <?= e($doc['codigo_documento']) ?><br>
                <strong>Versión:</strong> <?= e($doc['version']) ?><br>
                <strong>Estado:</strong> <?= e(strtoupper($doc['estado'])) ?>
            </td>
        </tr>
    </table>

    <h1>
        <?= ($doc['subtipo_instrumento'] ?? '') === 'Rubrica_Analitica' ? 'RÚBRICA ANALÍTICA DE EVALUACIÓN' : 'LISTA DE COTEJO DE DESEMPEÑO' ?>
    </h1>

    <h2>I. DATOS GENERALES</h2>
    <table class="data-table">
        <tr>
            <th style="width: 22%;">Programa de Estudios</th>
            <td><?= e($doc['nombre_programa']) ?> (<?= e($doc['codigo_cnof']) ?>)</td>
            <th style="width: 20%;">Unidad Didáctica</th>
            <td><?= e($doc['unidad_nombre']) ?></td>
        </tr>
        <tr>
            <th>Docente Responsable</th>
            <td><?= e($doc['docente_nombre']) ?></td>
            <th>Semestre / Fecha</th>
            <td><?= e($doc['semestre']) ?> — <?= e(date('d/m/Y', strtotime($doc['fecha_generacion']))) ?></td>
        </tr>
        <tr>
            <th>Indicador de Logro (CNOF)</th>
            <td colspan="3"><?= e($instrumentoData['indicador_logro'] ?? $doc['indicador_descripcion'] ?? '') ?></td>
        </tr>
    </table>

    <?php $criterios = $instrumentoData['criterios'] ?? []; ?>
    <h2>II. CRITERIOS DE EVALUACIÓN PONDERADOS (TOTAL: 20 PUNTOS — RN-01)</h2>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 8%;">Cód.</th>
                <th>Criterio de Evaluación Alineado a la Sesión</th>
                <?php if (($doc['subtipo_instrumento'] ?? '') === 'Rubrica_Analitica'): ?>
                    <th>Inicio</th>
                    <th>Proceso</th>
                    <th>Logrado</th>
                <?php endif; ?>
                <th style="width: 12%; text-align: center;">Puntaje Máx.</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($criterios as $idx => $crit): ?>
                <tr>
                    <td><strong>C<?= $idx + 1 ?></strong></td>
                    <td><?= e($crit['criterio'] ?? '') ?></td>
                    <?php if (($doc['subtipo_instrumento'] ?? '') === 'Rubrica_Analitica'): ?>
                        <td><?= e($crit['niveles']['inicio'] ?? '') ?></td>
                        <td><?= e($crit['niveles']['proceso'] ?? '') ?></td>
                        <td><?= e($crit['niveles']['logrado'] ?? '') ?></td>
                    <?php endif; ?>
                    <td style="text-align: center;"><strong><?= (int)($crit['puntaje_maximo'] ?? 0) ?> pts</strong></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>III. MATRIZ DE CALIFICACIÓN CON NÓMINA DE ESTUDIANTES (FORMATO IESTP)</h2>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 6%; text-align: center;">N°</th>
                <th style="width: 34%;">Nombres y Apellidos del Estudiante</th>
                <?php foreach ($criterios as $idx => $crit): ?>
                    <th style="text-align: center;">C<?= $idx + 1 ?> (<?= (int)$crit['puntaje_maximo'] ?> pts)</th>
                <?php endforeach; ?>
                <th style="width: 14%; text-align: center;">Puntaje Total (20 pts)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach (($instrumentoData['nomina_estudiantes'] ?? []) as $est): ?>
                <tr>
                    <td style="text-align: center;"><?= (int)$est['nro'] ?></td>
                    <td><?= e($est['apellidos_nombres']) ?></td>
                    <?php foreach ($criterios as $_): ?>
                        <td style="height: 22px;"></td>
                    <?php endforeach; ?>
                    <td></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <table class="signatures">
        <tr>
            <td style="width: 50%; padding-top: 35px;">
                __________________________________________<br>
                <strong><?= e($doc['docente_nombre']) ?></strong><br>
                Docente Evaluador
            </td>
            <td style="width: 50%; padding-top: 35px;">
                __________________________________________<br>
                <strong>Coordinación Académica</strong><br>
                <?= e($doc['institucion_nombre'] ?? 'IESTP Todas las Artes') ?>
            </td>
        </tr>
    </table>

</body>
</html>
