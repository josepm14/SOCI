<!-- Encabezado del Módulo de Auditoría (Fiel al Mockup 14.2 y Design System) -->
<div class="flex items-start gap-3 mb-6">
    <div class="w-11 h-11 rounded-full bg-slate-900 text-white flex items-center justify-center shrink-0 shadow-sm">
        <span class="material-symbols-outlined text-2xl">verified_user</span>
    </div>
    <div>
        <h1 class="text-2xl font-semibold text-slate-900">Módulo de Auditoría</h1>
        <p class="text-sm text-slate-600">Consulta y exporta el registro inmutable de acciones realizadas en el sistema (ISO/IEC 25010)</p>
    </div>
</div>

<!-- Barra Superior de Filtros (Mockup 14.2: Rango de Fechas, Usuario, Acción y Botón Buscar) -->
<form action="<?= url('/admin/auditoria') ?>" method="GET" class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 sm:p-5 mb-6">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
        <!-- Rango de Fechas -->
        <div class="md:col-span-4">
            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                Rango de Fechas:
            </label>
            <div class="grid grid-cols-2 gap-2">
                <div class="relative">
                    <input type="date"
                           name="fecha_inicio"
                           value="<?= e($filters['fecha_inicio'] ?? '') ?>"
                           title="Fecha inicial"
                           class="w-full min-h-[40px] px-3 py-1.5 rounded-md border border-slate-300 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-700">
                </div>
                <div class="relative">
                    <input type="date"
                           name="fecha_fin"
                           value="<?= e($filters['fecha_fin'] ?? '') ?>"
                           title="Fecha final"
                           class="w-full min-h-[40px] px-3 py-1.5 rounded-md border border-slate-300 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-700">
                </div>
            </div>
        </div>

        <!-- Selector de Usuario -->
        <div class="md:col-span-3">
            <label for="usuario_id" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                Usuario:
            </label>
            <select id="usuario_id"
                    name="usuario_id"
                    class="w-full min-h-[40px] px-3 py-1.5 rounded-md border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-700">
                <option value="">Todos los usuarios</option>
                <?php foreach ($usuarios as $u): ?>
                    <option value="<?= (int)$u['id'] ?>" <?= ((string)($filters['usuario_id'] ?? '') === (string)$u['id']) ? 'selected' : '' ?>>
                        <?= e($u['email']) ?> (<?= e($u['nombre']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Selector de Acción -->
        <div class="md:col-span-3">
            <label for="accion" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                Acción:
            </label>
            <select id="accion"
                    name="accion"
                    class="w-full min-h-[40px] px-3 py-1.5 rounded-md border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-700">
                <option value="">Todas las acciones</option>
                <?php foreach ($acciones as $act): ?>
                    <option value="<?= e($act) ?>" <?= (($filters['accion'] ?? '') === $act) ? 'selected' : '' ?>>
                        <?= e($act) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Botones Buscar / Limpiar -->
        <div class="md:col-span-2 flex items-center gap-2">
            <button type="submit"
                    class="flex-1 min-h-[40px] px-4 rounded-md bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium shadow-sm flex items-center justify-center gap-1.5 transition">
                <span class="material-symbols-outlined text-lg">search</span>
                <span>Buscar</span>
            </button>
            <?php if (!empty($filters['fecha_inicio']) || !empty($filters['fecha_fin']) || !empty($filters['usuario_id']) || !empty($filters['accion'])): ?>
                <a href="<?= url('/admin/auditoria') ?>"
                   title="Limpiar filtros"
                   class="min-h-[40px] px-2.5 rounded-md border border-slate-300 text-slate-700 hover:bg-slate-100 flex items-center justify-center transition">
                    <span class="material-symbols-outlined text-lg">filter_alt_off</span>
                </a>
            <?php endif; ?>
        </div>
    </div>
</form>

<!-- Tabla de Datos de Auditoría (Design System 5.5: Zebra-striping even:bg-slate-50, hover:bg-blue-50, máx 15 filas) -->
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-100 border-b border-slate-200 text-xs font-semibold text-slate-700 uppercase tracking-wider">
                    <th class="py-3.5 px-4">N°</th>
                    <th class="py-3.5 px-4">Fecha y Hora</th>
                    <th class="py-3.5 px-4">Usuario</th>
                    <th class="py-3.5 px-4">IP</th>
                    <th class="py-3.5 px-4">Acción</th>
                    <th class="py-3.5 px-4">Detalle</th>
                    <th class="py-3.5 px-4">Módulo</th>
                    <th class="py-3.5 px-4 text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-sm">
                <?php if (empty($logs)): ?>
                    <tr>
                        <td colspan="8" class="py-8 px-4 text-center text-slate-500">
                            No se encontraron registros en la bitácora con los filtros seleccionados.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($logs as $log): ?>
                        <tr class="even:bg-slate-50 hover:bg-blue-50 transition">
                            <td class="py-3 px-4 font-semibold text-slate-900"><?= (int)$log['id'] ?></td>
                            <td class="py-3 px-4 text-slate-700 whitespace-nowrap">
                                <?= e(date('d/m/Y H:i:s', strtotime($log['timestamp']))) ?>
                            </td>
                            <td class="py-3 px-4 font-medium text-slate-900"><?= e($log['usuario_email']) ?></td>
                            <td class="py-3 px-4 font-mono text-xs text-slate-600"><?= e($log['ip_address']) ?></td>
                            <td class="py-3 px-4 text-slate-800 font-medium"><?= e($log['accion']) ?></td>
                            <td class="py-3 px-4 text-slate-600"><?= e($log['detalle']) ?></td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700 border border-slate-200">
                                    <?= e($log['modulo']) ?>
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <button type="button"
                                        onclick='openLogDetail(<?= json_encode([
                                            "id" => $log["id"],
                                            "timestamp" => date("d/m/Y H:i:s", strtotime($log["timestamp"])),
                                            "usuario_email" => $log["usuario_email"],
                                            "usuario_nombre" => $log["usuario_nombre"],
                                            "rol" => $log["nombre_rol"],
                                            "ip" => $log["ip_address"],
                                            "modulo" => $log["modulo"],
                                            "accion" => $log["accion"],
                                            "detalle" => $log["detalle"]
                                        ], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'
                                        title="Ver detalle de auditoría"
                                        class="inline-flex items-center justify-center w-8 h-8 rounded-md border border-slate-300 bg-white text-slate-700 hover:bg-blue-50 hover:text-blue-700 hover:border-blue-300 transition">
                                    <span class="material-symbols-outlined text-lg">visibility</span>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pie de Tabla: Paginación (máx 15 registros) y Botón Exportar Bitácora (Mockup 14.2) -->
    <?php
        $queryBase = http_build_query(array_filter($filters, fn($v) => $v !== ''));
        $queryPrefix = $queryBase !== '' ? $queryBase . '&' : '';
        $startItem = $pagination['total'] > 0 ? (($pagination['page'] - 1) * $pagination['per_page']) + 1 : 0;
        $endItem = min($pagination['total'], $pagination['page'] * $pagination['per_page']);
    ?>
    <div class="px-6 py-4 bg-white border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="text-xs text-slate-600">
            Mostrando <strong><?= $startItem ?>-<?= $endItem ?></strong> de <strong><?= (int)$pagination['total'] ?></strong> registros (Máx. <?= (int)$pagination['per_page'] ?> por vista)
        </div>

        <!-- Controles de Paginación -->
        <div class="flex items-center gap-1">
            <?php if ($pagination['page'] > 1): ?>
                <a href="<?= url('/admin/auditoria?' . $queryPrefix . 'page=' . ($pagination['page'] - 1)) ?>"
                   class="min-h-[36px] px-2.5 rounded-md border border-slate-300 text-slate-700 hover:bg-slate-100 flex items-center">
                    <span class="material-symbols-outlined text-base">chevron_left</span>
                </a>
            <?php endif; ?>

            <?php for ($p = 1; $p <= $pagination['total_pages']; $p++): ?>
                <a href="<?= url('/admin/auditoria?' . $queryPrefix . 'page=' . $p) ?>"
                   class="min-h-[36px] min-w-[36px] px-2.5 rounded-md text-xs font-semibold flex items-center justify-center transition <?= $p === $pagination['page'] ? 'bg-blue-700 text-white shadow-sm' : 'border border-slate-300 text-slate-700 hover:bg-slate-100' ?>">
                    <?= $p ?>
                </a>
            <?php endfor; ?>

            <?php if ($pagination['page'] < $pagination['total_pages']): ?>
                <a href="<?= url('/admin/auditoria?' . $queryPrefix . 'page=' . ($pagination['page'] + 1)) ?>"
                   class="min-h-[36px] px-2.5 rounded-md border border-slate-300 text-slate-700 hover:bg-slate-100 flex items-center">
                    <span class="material-symbols-outlined text-base">chevron_right</span>
                </a>
            <?php endif; ?>
        </div>

        <!-- Botones de Exportación de Bitácora (HU-02 Escenario 3: CSV / PDF) -->
        <div class="flex items-center gap-2">
            <a href="<?= url('/admin/auditoria/export?' . $queryPrefix . 'format=csv') ?>"
               class="min-h-[40px] px-3.5 rounded-md border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 text-xs font-semibold flex items-center gap-1.5 transition">
                <span class="material-symbols-outlined text-lg text-emerald-600">download</span>
                <span>Exportar Bitácora (CSV)</span>
            </a>
            <a href="<?= url('/admin/auditoria/export?' . $queryPrefix . 'format=pdf') ?>"
               target="_blank"
               class="min-h-[40px] px-3.5 rounded-md bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold shadow-sm flex items-center gap-1.5 transition">
                <span class="material-symbols-outlined text-lg">picture_as_pdf</span>
                <span>Exportar PDF</span>
            </a>
        </div>
    </div>
</div>

<!-- Banner Informativo de Inmutabilidad (Mockup 14.2 y HU-02 RN-01) -->
<div class="mt-4 p-3.5 rounded-lg bg-slate-100 border border-slate-300 text-slate-700 flex items-center gap-2.5 text-xs font-medium">
    <span class="material-symbols-outlined text-slate-600 text-lg">info</span>
    <span>Los logs no pueden ser eliminados por usuarios estándar. Registro protegido en modo de solo lectura (Append-Only).</span>
</div>

<!-- Modal MD3: Detalle de Evento de Auditoría (Design System 5.2: backdrop-blur-sm bg-slate-900/50) -->
<div id="logDetailModal" class="hidden fixed inset-0 z-50 backdrop-blur-sm bg-slate-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl border border-slate-200 max-w-lg w-full overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h3 class="text-lg font-semibold text-slate-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-blue-700">policy</span>
                Detalle Inmutable del Evento #<span id="m_id"></span>
            </h3>
            <button type="button" onclick="closeLogDetail()" class="text-slate-400 hover:text-slate-700">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="p-6 text-sm space-y-3">
            <div class="grid grid-cols-2 gap-3 bg-slate-50 p-3.5 rounded-lg border border-slate-200">
                <div>
                    <span class="text-xs text-slate-500 block">Fecha y Hora Exacta</span>
                    <span id="m_timestamp" class="font-semibold text-slate-900"></span>
                </div>
                <div>
                    <span class="text-xs text-slate-500 block">Dirección IP de Origen</span>
                    <span id="m_ip" class="font-mono font-semibold text-slate-900"></span>
                </div>
                <div>
                    <span class="text-xs text-slate-500 block">Usuario Ejecutor</span>
                    <span id="m_usuario" class="font-semibold text-slate-900"></span>
                </div>
                <div>
                    <span class="text-xs text-slate-500 block">Rol / Módulo</span>
                    <span id="m_modulo" class="font-semibold text-blue-700"></span>
                </div>
            </div>
            <div>
                <span class="text-xs font-semibold text-slate-500 uppercase">Acción Registrada:</span>
                <p id="m_accion" class="text-slate-900 font-medium mt-0.5"></p>
            </div>
            <div>
                <span class="text-xs font-semibold text-slate-500 uppercase">Detalle Técnico de Trazabilidad:</span>
                <p id="m_detalle" class="text-slate-700 mt-0.5 p-3 rounded bg-slate-50 border border-slate-200"></p>
            </div>
        </div>
        <div class="px-6 py-3 bg-slate-50 border-t border-slate-200 flex justify-end">
            <button type="button"
                    onclick="closeLogDetail()"
                    class="min-h-[40px] px-4 rounded-md bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium shadow-sm transition">
                Cerrar
            </button>
        </div>
    </div>
</div>

<script>
    function openLogDetail(data) {
        document.getElementById('m_id').textContent = data.id;
        document.getElementById('m_timestamp').textContent = data.timestamp;
        document.getElementById('m_ip').textContent = data.ip;
        document.getElementById('m_usuario').textContent = data.usuario_email + ' (' + data.usuario_nombre + ')';
        document.getElementById('m_modulo').textContent = data.rol + ' / ' + data.modulo;
        document.getElementById('m_accion').textContent = data.accion;
        document.getElementById('m_detalle').textContent = data.detalle;
        document.getElementById('logDetailModal').classList.remove('hidden');
    }

    function closeLogDetail() {
        document.getElementById('logDetailModal').classList.add('hidden');
    }
</script>
