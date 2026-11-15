<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= e($title) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-white text-slate-900 p-8 max-w-5xl mx-auto">
    <div class="no-print mb-6 flex items-center justify-between bg-slate-100 p-4 rounded-lg border border-slate-300">
        <span class="text-sm text-slate-700 font-medium">Vista oficial de impresión / exportación PDF de la Bitácora de Auditoría</span>
        <div class="flex gap-2">
            <button onclick="window.print()" class="min-h-[40px] px-4 rounded-md bg-blue-700 text-white text-sm font-semibold">
                Imprimir / Guardar como PDF
            </button>
            <button onclick="window.close()" class="min-h-[40px] px-4 rounded-md border border-slate-300 bg-white text-slate-700 text-sm font-semibold">
                Cerrar
            </button>
        </div>
    </div>

    <div class="border-b-2 border-slate-800 pb-4 mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold uppercase"><?= e($user['institucion_nombre'] ?? 'IESTP Todas las Artes') ?></h1>
            <p class="text-sm font-semibold text-slate-700">REPORTE OFICIAL DE AUDITORÍA Y TRAZABILIDAD DEL SISTEMA (SOCI)</p>
            <p class="text-xs text-slate-500 mt-1">Generado por: <?= e($user['nombre']) ?> (<?= e($user['email']) ?>) | Fecha: <?= date('d/m/Y H:i:s') ?></p>
        </div>
        <div class="text-right text-xs text-slate-600">
            <p class="font-bold">ISO/IEC 25010</p>
            <p>Total registros: <?= count($rows) ?></p>
        </div>
    </div>

    <table class="w-full text-left border-collapse border border-slate-300 text-xs">
        <thead>
            <tr class="bg-slate-100 border-b border-slate-300 font-semibold uppercase">
                <th class="border border-slate-300 py-2 px-2">N°</th>
                <th class="border border-slate-300 py-2 px-2">Fecha y Hora</th>
                <th class="border border-slate-300 py-2 px-2">Usuario</th>
                <th class="border border-slate-300 py-2 px-2">IP</th>
                <th class="border border-slate-300 py-2 px-2">Acción</th>
                <th class="border border-slate-300 py-2 px-2">Detalle</th>
                <th class="border border-slate-300 py-2 px-2">Módulo</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $r): ?>
                <tr class="even:bg-slate-50">
                    <td class="border border-slate-300 py-1.5 px-2 font-semibold"><?= (int)$r['id'] ?></td>
                    <td class="border border-slate-300 py-1.5 px-2"><?= e(date('d/m/Y H:i:s', strtotime($r['timestamp']))) ?></td>
                    <td class="border border-slate-300 py-1.5 px-2"><?= e($r['usuario_email']) ?></td>
                    <td class="border border-slate-300 py-1.5 px-2 font-mono"><?= e($r['ip_address']) ?></td>
                    <td class="border border-slate-300 py-1.5 px-2 font-medium"><?= e($r['accion']) ?></td>
                    <td class="border border-slate-300 py-1.5 px-2"><?= e($r['detalle']) ?></td>
                    <td class="border border-slate-300 py-1.5 px-2"><?= e($r['modulo']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <script>
        window.addEventListener('load', () => {
            setTimeout(() => window.print(), 300);
        });
    </script>
</body>
</html>
