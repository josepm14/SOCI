<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sesión de Aprendizaje — <?= e($doc['codigo_documento']) ?></title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10.5pt;
            line-height: 1.45;
            color: #0F172A;
            margin: 25px 35px;
        }
        .header-table {
            width: 100%;
            border-bottom: 2px solid #1D4ED8;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        h1 {
            font-size: 14pt;
            text-align: center;
            margin: 8px 0 4px 0;
            text-transform: uppercase;
        }
        h2 {
            font-size: 11pt;
            background-color: #F1F5F9;
            border-left: 4px solid #1D4ED8;
            padding: 5px 10px;
            margin-top: 14px;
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
            left: 15%;
            font-size: 56pt;
            color: rgba(220, 38, 38, 0.14);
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
                <strong>Formato Institucional de Sesión de Aprendizaje — <?= e($doc['codigo_documento']) ?> (<?= e($doc['version']) ?>)</strong>
                <span style="margin-left: 10px; font-size: 9.5pt; color: #475569;">Estado: <?= e($doc['estado']) ?></span>
            </div>
            <button onclick="window.print()" style="background:#1D4ED8;color:#fff;border:none;padding:8px 16px;border-radius:4px;cursor:pointer;font-weight:bold;">
                Imprimir / Guardar como PDF
            </button>
        </div>
    <?php endif; ?>

    <!-- Regla de Negocio HU-09 RN-04: Marca de agua BORRADOR solo se deshabilita cuando el docente hizo clic en "Aprobar Sesión" -->
    <?php if ($doc['estado'] !== 'Aprobado'): ?>
        <div class="watermark">BORRADOR — NO APROBADO</div>
    <?php endif; ?>

    <table class="header-table">
        <tr>
            <td>
                <strong>MINISTERIO DE EDUCACIÓN — EDUCACIÓN SUPERIOR TECNOLÓGICA</strong><br>
                <span style="font-size: 13pt; font-weight: bold; color: #1D4ED8;"><?= e($doc['institucion_nombre'] ?? 'IESTP Todas las Artes') ?></span><br>
                <span style="font-size: 9pt; color: #475569;">RUC: <?= e($doc['institucion_ruc'] ?? '20123456789') ?> | Diseño Didáctico por Competencias CNOF</span>
            </td>
            <td style="text-align: right; font-size: 9.5pt;">
                <strong>Código:</strong> <?= e($doc['codigo_documento']) ?><br>
                <strong>Versión:</strong> <?= e($doc['version']) ?><br>
                <strong>Estado:</strong> <?= e(strtoupper($doc['estado'])) ?>
            </td>
        </tr>
    </table>

    <h1>SESIÓN DE APRENDIZAJE — <?= e($doc['unidad_nombre']) ?></h1>

    <h2>I. DATOS GENERALES</h2>
    <table class="data-table">
        <tr>
            <th style="width: 24%;">Programa de Estudios</th>
            <td><?= e($doc['nombre_programa']) ?> (<?= e($doc['codigo_cnof']) ?>)</td>
            <th style="width: 20%;">Unidad Didáctica</th>
            <td><?= e($doc['unidad_nombre']) ?></td>
        </tr>
        <tr>
            <th>Docente Responsable</th>
            <td><?= e($doc['docente_nombre']) ?></td>
            <th>Duración Total (RN-01)</th>
            <td><strong><?= (int)($doc['duracion_minutos'] ?? 180) ?> minutos</strong> (<?= round(((int)($doc['duracion_minutos'] ?? 180)) / 60, 1) ?> horas)</td>
        </tr>
        <tr>
            <th>Indicador de Logro Heredado (RN-02)</th>
            <td colspan="3">
                <strong><?= e($doc['codigo_indicador'] ?? $sesionData['codigo_indicador'] ?? 'IL-01') ?>:</strong>
                <?= e($sesionData['indicador_logro'] ?? $doc['indicador_descripcion'] ?? '') ?>
            </td>
        </tr>
    </table>

    <?php $mom = $sesionData['momentos'] ?? []; ?>
    <h2>II. SECUENCIA DIDÁCTICA — MOMENTOS PEDAGÓGICOS</h2>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 16%;">Momento</th>
                <th>Estrategias y Actividades Pedagógicas</th>
                <th style="width: 14%; text-align: center;">Tiempo</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>1. INICIO</strong></td>
                <td>
                    <strong>• Motivación:</strong> <?= e($mom['inicio']['motivacion'] ?? '') ?><br><br>
                    <strong>• Saberes Previos:</strong> <?= e($mom['inicio']['saberes_previos'] ?? '') ?><br><br>
                    <strong>• Conflicto Cognitivo:</strong> <?= e($mom['inicio']['conflicto_cognitivo'] ?? '') ?>
                </td>
                <td style="text-align: center;"><strong><?= (int)($mom['inicio']['minutos'] ?? 30) ?> min</strong></td>
            </tr>
            <tr>
                <td><strong>2. DESARROLLO</strong></td>
                <td>
                    <strong>• Construcción del Aprendizaje:</strong> <?= e($mom['desarrollo']['construccion'] ?? '') ?><br><br>
                    <strong>• Aplicación Práctica:</strong> <?= e($mom['desarrollo']['aplicacion'] ?? '') ?>
                </td>
                <td style="text-align: center;"><strong><?= (int)($mom['desarrollo']['minutos'] ?? 120) ?> min</strong></td>
            </tr>
            <tr>
                <td><strong>3. CIERRE</strong></td>
                <td>
                    <strong>• Reflexión (Metacognición):</strong> <?= e($mom['cierre']['reflexion'] ?? '') ?><br><br>
                    <strong>• Evaluación:</strong> <?= e($mom['cierre']['evaluacion'] ?? '') ?><br><br>
                    <strong>• Retroalimentación:</strong> <?= e($mom['cierre']['retroalimentacion'] ?? '') ?>
                </td>
                <td style="text-align: center;"><strong><?= (int)($mom['cierre']['minutos'] ?? 30) ?> min</strong></td>
            </tr>
        </tbody>
    </table>

    <h2>III. EVALUACIÓN DE LOS APRENDIZAJES (ALINEADA AL INDICADOR — ESCENARIO 4)</h2>
    <table class="data-table">
        <thead>
            <tr>
                <th>Criterio de Evaluación</th>
                <th style="width: 24%;">Técnica</th>
                <th style="width: 24%;">Instrumento</th>
                <th style="width: 12%; text-align: center;">Puntaje</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?= e($sesionData['evaluacion_aprendizaje']['criterio'] ?? $sesionData['indicador_logro'] ?? '') ?></td>
                <td><?= e($sesionData['evaluacion_aprendizaje']['tecnica'] ?? 'Observación Sistemática') ?></td>
                <td><?= e($sesionData['evaluacion_aprendizaje']['instrumento'] ?? 'Lista de Cotejo / Rúbrica Analítica') ?></td>
                <td style="text-align: center;"><strong><?= (int)($sesionData['evaluacion_aprendizaje']['puntaje'] ?? 20) ?> pts</strong></td>
            </tr>
        </tbody>
    </table>

    <table class="signatures">
        <tr>
            <td style="width: 50%; padding-top: 38px;">
                __________________________________________<br>
                <strong><?= e($doc['docente_nombre']) ?></strong><br>
                Docente de la Unidad Didáctica
            </td>
            <td style="width: 50%; padding-top: 38px;">
                __________________________________________<br>
                <strong>Coordinador del Programa de Estudios</strong><br>
                <?= e($doc['institucion_nombre'] ?? 'IESTP Todas las Artes') ?>
            </td>
        </tr>
    </table>

</body>
</html>
