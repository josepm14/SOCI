<!-- Encabezado del Módulo de Copias de Seguridad (HU-03 y Design System) -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div class="flex items-start gap-3">
        <div class="w-11 h-11 rounded-full bg-blue-700 text-white flex items-center justify-center shrink-0 shadow-sm">
            <span class="material-symbols-outlined text-2xl">backup</span>
        </div>
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Módulo de Copias de Seguridad (Backups SQL)</h1>
            <p class="text-sm text-slate-600">Resguardo automatizado y descarga de la base de datos relacional y JSON (<code class="font-mono text-xs bg-slate-200 px-1.5 py-0.5 rounded">soci_db</code>)</p>
        </div>
    </div>

    <!-- Acciones de Generación de Respaldo (HU-03 Escenarios 1 y 3) -->
    <div class="flex flex-wrap items-center gap-2">
        <form action="<?= url('/admin/backups/generate') ?>" method="POST" class="inline">
            <input type="hidden" name="tipo" value="Automatico">
            <button type="submit"
                    title="Ejecutar ahora la tarea programada de las 02:00 AM"
                    class="min-h-[40px] px-3.5 rounded-md border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 text-sm font-medium flex items-center gap-1.5 transition">
                <span class="material-symbols-outlined text-lg text-blue-700">schedule</span>
                <span>Simular Cron (02:00 AM)</span>
            </button>
        </form>

        <form action="<?= url('/admin/backups/generate') ?>" method="POST" class="inline">
            <input type="hidden" name="tipo" value="Manual">
            <button type="submit"
                    class="min-h-[40px] px-4 rounded-md bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold shadow-sm flex items-center gap-2 transition">
                <span class="material-symbols-outlined text-lg">cloud_download</span>
                <span>Generar Backup Ahora</span>
            </button>
        </form>
    </div>
</div>

<!-- Tarjetas de Estado de Programación Automática (HU-03 RN-01: Semanal a las 02:00 AM) -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm flex items-start gap-3.5">
        <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-2xl">event_repeat</span>
        </div>
        <div>
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Frecuencia Programada (RN-01)</span>
            <p class="text-base font-semibold text-slate-900 mt-0.5">Semanal — Domingos 02:00 AM</p>
            <p class="text-xs text-emerald-600 font-medium mt-1">Próxima ejecución: <?= e($nextAutoBackup) ?></p>
        </div>
    </div>

    <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm flex items-start gap-3.5">
        <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-2xl">database</span>
        </div>
        <div>
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Integridad del Esquema (RN-03)</span>
            <p class="text-base font-semibold text-slate-900 mt-0.5">MySQL 8.0 (3FN + JSON Nativo)</p>
            <p class="text-xs text-slate-500 mt-1">Codificación preservada: <code class="font-mono">utf8mb4_unicode_ci</code></p>
        </div>
    </div>

    <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm flex items-start gap-3.5">
        <div class="w-10 h-10 rounded-lg bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-2xl">terminal</span>
        </div>
        <div>
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Script CLI Automatizado</span>
            <p class="text-xs font-mono text-slate-800 bg-slate-100 px-2 py-1 rounded mt-1 border border-slate-200">
                0 2 * * 0 php cli/cron_backup.php
            </p>
            <p class="text-xs text-slate-500 mt-1">Exclusivo para rol Administrador (RN-02)</p>
        </div>
    </div>
</div>

<!-- Tabla Histórica de Copias de Seguridad (Design System 5.5: Zebra-striping even:bg-slate-50, hover:bg-blue-50, máx 15 filas) -->
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
        <div>
            <h2 class="text-lg font-semibold text-slate-800">Historial de Copias SQL Generadas</h2>
            <p class="text-xs text-slate-500">Haz clic en "Descargar SQL" para resguardar una copia local del archivo <code class="font-mono">.sql</code></p>
        </div>
        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
            Total respaldos: <?= (int)$pagination['total'] ?>
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-100 border-b border-slate-200 text-xs font-semibold text-slate-700 uppercase tracking-wider">
                    <th class="py-3.5 px-4">ID</th>
                    <th class="py-3.5 px-4">Nombre de Archivo (.sql)</th>
                    <th class="py-3.5 px-4">Fecha y Hora de Generación</th>
                    <th class="py-3.5 px-4">Tamaño</th>
                    <th class="py-3.5 px-4">Tipo</th>
                    <th class="py-3.5 px-4">Ejecutado Por</th>
                    <th class="py-3.5 px-4">Estado</th>
                    <th class="py-3.5 px-4 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-sm">
                <?php if (empty($backups)): ?>
                    <tr>
                        <td colspan="8" class="py-8 px-4 text-center text-slate-500">
                            Aún no se han registrado copias de seguridad.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($backups as $b): ?>
                        <tr class="even:bg-slate-50 hover:bg-blue-50 transition">
                            <td class="py-3 px-4 font-semibold text-slate-900">#<?= (int)$b['id'] ?></td>
                            <td class="py-3 px-4 font-mono text-xs font-semibold text-blue-700">
                                <?= e($b['nombre_archivo']) ?>
                            </td>
                            <td class="py-3 px-4 text-slate-700">
                                <?= e(date('d/m/Y H:i:s', strtotime($b['fecha_generacion']))) ?>
                            </td>
                            <td class="py-3 px-4 text-slate-600"><?= number_format((float)$b['tamano_kb'], 2) ?> KB</td>
                            <td class="py-3 px-4">
                                <?php if ($b['tipo'] === 'Automatico'): ?>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                        <span class="material-symbols-outlined text-sm">schedule</span> Automático (02:00 AM)
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700 border border-slate-300">
                                        <span class="material-symbols-outlined text-sm">person</span> Manual
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="py-3 px-4 text-slate-600 text-xs"><?= e($b['ejecutado_por']) ?></td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <span class="material-symbols-outlined text-sm">check_circle</span> <?= e($b['estado']) ?>
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="<?= url('/admin/backups/download?id=' . (int)$b['id']) ?>"
                                   class="inline-flex items-center gap-1.5 min-h-[36px] px-3 rounded-md bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold shadow-sm transition">
                                    <span class="material-symbols-outlined text-base">download</span>
                                    <span>Descargar SQL</span>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
