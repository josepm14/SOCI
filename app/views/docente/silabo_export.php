<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sílabo Institucional — <?= e($doc['codigo_documento']) ?></title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11pt;
            line-height: 1.45;
            color: #0F172A;
            margin: 25px 35px;
        }
        .header-table {
            width: 100%;
            border-bottom: 2px solid #1D4ED8;
            padding-bottom: 10px;
            margin-bottom: 18px;
        }
        h1 {
            font-size: 15pt;
            text-align: center;
            margin: 10px 0 4px 0;
            color: #0F172A;
            text-transform: uppercase;
        }
        h2 {
            font-size: 11.5pt;
            background-color: #F1F5F9;
            border-left: 4px solid #1D4ED8;
            padding: 5px 10px;
            margin-top: 16px;
            margin-bottom: 8px;
            text-transform: uppercase;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            font-size: 9.5pt;
        }
        table.data-table th, table.data-table td {
            border: 1px solid #CBD5E1;
            padding: 6px 8px;
            vertical-align: top;
            text-align: left;
        }
        table.data-table th {
            background-color: #E2E8F0;
            font-weight: bold;
        }
        .watermark {
            position: fixed;
            top: 42%;
            left: 18%;
            font-size: 56pt;
            color: rgba(220, 38, 38, 0.12);
            transform: rotate(-30deg);
            font-weight: bold;
            pointer-events: none;
            z-index: -1;
        }
        .signatures {
            width: 100%;
            margin-top: 48px;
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
            body { margin: 10mm 15mm; }
        }
    </style>
</head>
<body>

    <?php if (($format ?? 'pdf') === 'pdf'): ?>
        <div class="no-print">
            <div>
                <strong>Vista Institucional de Exportación PDF — <?= e($doc['codigo_documento']) ?> (<?= e($doc['version']) ?>)</strong>
                <span style="margin-left: 10px; font-size: 9.5pt; color: #475569;">Estado: <?= e($doc['estado']) ?></span>
            </div>
            <button onclick="window.print()" style="background:#1D4ED8;color:#fff;border:none;padding:8px 16px;border-radius:4px;cursor:pointer;font-weight:bold;">
                Imprimir / Guardar como PDF
            </button>
        </div>
    <?php endif; ?>

    <?php if ($doc['estado'] !== 'Aprobado'): ?>
        <div class="watermark">BORRADOR EN REVISIÓN</div>
    <?php endif; ?>

    <table class="header-table">
        <tr>
            <td>
                <strong>MINISTERIO DE EDUCACIÓN — EDUCACIÓN SUPERIOR TECNOLÓGICA</strong><br>
                <span style="font-size: 13pt; font-weight: bold; color: #1D4ED8;"><?= e($doc['institucion_nombre'] ?? 'IESTP Todas las Artes') ?></span><br>
                <span style="font-size: 9pt; color: #475569;">RUC: <?= e($doc['institucion_ruc'] ?? '20123456789') ?> | Documento Normado CNOF / RVM N.° 049-2022-MINEDU</span>
            </td>
            <td style="text-align: right; font-size: 9.5pt;">
                <strong>Código:</strong> <?= e($doc['codigo_documento']) ?><br>
                <strong>Versión:</strong> <?= e($doc['version']) ?><br>
                <strong>Estado:</strong> <?= e(strtoupper($doc['estado'])) ?>
            </td>
        </tr>
    </table>

    <h1>SÍLABO DE LA UNIDAD DIDÁCTICA: <?= e($doc['unidad_nombre']) ?></h1>

    <h2>I. DATOS GENERALES (CNOF OFICIAL)</h2>
    <table class="data-table">
        <tr>
            <th style="width: 28%;">Programa de Estudios</th>
            <td><?= e($doc['nombre_programa']) ?> (Código CNOF: <?= e($doc['codigo_cnof']) ?>)</td>
            <th style="width: 22%;">Módulo Formativo</th>
            <td><?= e($doc['modulo_formativo']) ?></td>
        </tr>
        <tr>
            <th>Unidad Didáctica</th>
            <td><?= e($doc['unidad_nombre']) ?></td>
            <th>Periodo / Semestre</th>
            <td>Ciclo <?= e($doc['periodo_academico']) ?> (<?= e($doc['semestre']) ?>)</td>
        </tr>
        <tr>
            <th>Créditos Oficiales (RN-01)</th>
            <td><strong><?= (int)$doc['creditos'] ?> Créditos</strong></td>
            <th>Total de Horas (RN-01)</th>
            <td><strong><?= (int)$doc['horas'] ?> Horas</strong> (<?= (int)$doc['horas_teoricas'] ?> Teóricas / <?= (int)$doc['horas_practicas'] ?> Prácticas)</td>
        </tr>
        <tr>
            <th>Docente Responsable</th>
            <td colspan="3"><?= e($doc['docente_nombre']) ?> (<?= e($doc['docente_email']) ?>)</td>
        </tr>
    </table>

    <h2>II. UNIDAD DE COMPETENCIA VINCULADA AL MÓDULO (INMUTABLE CNOF)</h2>
    <p><?= e($doc['unidad_competencia']) ?></p>

    <h2>III. CAPACIDAD DE LA UNIDAD DIDÁCTICA E INDICADORES DE LOGRO</h2>
    <p><strong>Capacidad:</strong> <?= e($silaboData['capacidad'] ?? $doc['capacidad_ud']) ?></p>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 15%;">Código</th>
                <th>Indicador de Logro de la Capacidad (Oficial MySQL CNOF)</th>
                <th style="width: 20%;">Semanas</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach (($silaboData['indicadores'] ?? []) as $ind): ?>
                <tr>
                    <td><strong><?= e($ind['codigo'] ?? 'IL') ?></strong></td>
                    <td><?= e($ind['descripcion'] ?? '') ?></td>
                    <td><?= e($ind['semanas_sugeridas'] ?? 'Semanas 1-16') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>IV. COMPETENCIAS PARA LA EMPLEABILIDAD (TRANSVERSALES) E HISTORIA SUMILLA</h2>
    <p><strong>Sumilla:</strong> <?= e($silaboData['sumilla'] ?? $doc['sumilla_base']) ?></p>
    <p><strong>Competencias Transversales:</strong> <?= e(implode(' | ', $silaboData['competencias_transversales'] ?? [])) ?></p>

    <h2>V. PROGRAMACIÓN DE ACTIVIDADES (16 SEMANAS LECTIVAS + 2 SEMANAS EFSRT)</h2>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 10%;">Semana</th>
                <th style="width: 12%;">Indicador</th>
                <th>Contenidos y Actividades de Aprendizaje</th>
                <th style="width: 14%;">Horas (T / P)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach (($silaboData['programacion_semanal'] ?? []) as $sem): ?>
                <tr>
                    <td><strong>Sem. <?= (int)$sem['semana'] ?></strong> (<?= e($sem['tipo_semana'] ?? 'Lectiva') ?>)</td>
                    <td><?= e($sem['codigo_indicador'] ?? '') ?></td>
                    <td>
                        <strong><?= e($sem['contenido'] ?? '') ?></strong><br>
                        <span><?= e($sem['actividad'] ?? '') ?></span>
                    </td>
                    <td>
                        <?php if (($sem['tipo_semana'] ?? '') === 'EFSRT'): ?>
                            EFSRT
                        <?php else: ?>
                            <?= (int)($sem['horas_teoricas'] ?? 0) ?>T / <?= (int)($sem['horas_practicas'] ?? 0) ?>P (<?= (int)($sem['horas_semana'] ?? 0) ?>h)
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>VI. SISTEMA DE EVALUACIÓN INSTITUCIONAL (EP, ET, EF, PC)</h2>
    <p>
        <strong>Fórmula de Promedio Final:</strong> <?= e($silaboData['evaluacion']['formula'] ?? 'PF = 0.30(EP) + 0.30(ET) + 0.30(EF) + 0.10(PC)') ?><br>
        Evaluación Parcial (EP): <?= (int)($silaboData['evaluacion']['EP'] ?? 30) ?>% |
        Evaluación de Taller (ET): <?= (int)($silaboData['evaluacion']['ET'] ?? 30) ?>% |
        Evaluación Final (EF): <?= (int)($silaboData['evaluacion']['EF'] ?? 30) ?>% |
        Prácticas Calificadas (PC): <?= (int)($silaboData['evaluacion']['PC'] ?? 10) ?>% — Nota mínima aprobatoria: 13 puntos (escala vigesimal 0-20).
    </p>

    <h2>VII. METODOLOGÍA Y BIBLIOGRAFÍA OFICIAL</h2>
    <p><strong>Metodología:</strong> <?= e($silaboData['metodologia'] ?? '') ?></p>
    <ul>
        <?php foreach (($silaboData['bibliografia'] ?? []) as $bib): ?>
            <li><?= e((string)$bib) ?></li>
        <?php endforeach; ?>
    </ul>

    <table class="signatures">
        <tr>
            <td style="width: 50%; padding-top: 35px;">
                __________________________________________<br>
                <strong><?= e($doc['docente_nombre']) ?></strong><br>
                Docente Responsable de la Unidad Didáctica
            </td>
            <td style="width: 50%; padding-top: 35px;">
                __________________________________________<br>
                <strong>Coordinación / Dirección Académica</strong><br>
                <?= e($doc['institucion_nombre'] ?? 'IESTP Todas las Artes') ?>
            </td>
        </tr>
    </table>

</body>
</html>
