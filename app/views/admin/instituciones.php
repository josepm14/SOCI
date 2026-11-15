<!-- Encabezado del Módulo de Instituciones y Suscripciones B2B (HU-04 y Design System) -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div class="flex items-start gap-3">
        <div class="w-11 h-11 rounded-full bg-blue-700 text-white flex items-center justify-center shrink-0 shadow-sm">
            <span class="material-symbols-outlined text-2xl">domain</span>
        </div>
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Instituciones (IESTP) y Suscripciones B2B</h1>
            <p class="text-sm text-slate-600">Control de comercialización SaaS, aislamiento multi-institución y vigencia de acceso docente (HU-04)</p>
        </div>
    </div>

    <button type="button"
            onclick="openInstModal()"
            class="min-h-[40px] px-4 rounded-md bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold shadow-sm flex items-center gap-2 transition">
        <span class="material-symbols-outlined text-lg">add_business</span>
        <span>+ Registrar IESTP</span>
    </button>
</div>

<!-- Alerta In-page si ocurrió un error de validación (ej. RUC duplicado o no de 11 dígitos - RN-02) -->
<?php if (!empty($errorModal)): ?>
    <div role="alert" class="mb-6 p-4 rounded-md bg-red-50 border border-red-200 text-red-700 flex items-start gap-2.5 text-sm">
        <span class="material-symbols-outlined text-red-600 text-xl shrink-0">error</span>
        <div>
            <span class="font-semibold block">Error en validación institucional (RN-02)</span>
            <span><?= e($errorModal) ?></span>
        </div>
    </div>
<?php endif; ?>

<!-- Tarjetas de Resumen Semafórico de Suscripciones (HU-04 Sección 4 Diseño y UI) -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm flex items-center justify-between">
        <div>
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">IESTP con Suscripción Vigente</span>
            <p class="text-2xl font-bold text-emerald-600 mt-1"><?= (int)$summary['activas'] ?></p>
            <p class="text-xs text-slate-500 mt-0.5">Acceso docente 100% habilitado</p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
            <span class="material-symbols-outlined text-3xl">verified</span>
        </div>
    </div>

    <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm flex items-center justify-between">
        <div>
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Suscripciones por Vencer (≤ 30 días)</span>
            <p class="text-2xl font-bold text-amber-600 mt-1"><?= (int)$summary['por_vencer'] ?></p>
            <p class="text-xs text-slate-500 mt-0.5">Requieren renovación preventiva</p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
            <span class="material-symbols-outlined text-3xl">schedule</span>
        </div>
    </div>

    <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm flex items-center justify-between">
        <div>
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Vencidas o Suspendidas (RN-01)</span>
            <p class="text-2xl font-bold text-red-600 mt-1"><?= (int)$summary['vencidas'] ?></p>
            <p class="text-xs text-slate-500 mt-0.5">Acceso bloqueado a sus docentes</p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center">
            <span class="material-symbols-outlined text-3xl">block</span>
        </div>
    </div>
</div>

<!-- Barra de Búsqueda y Filtro -->
<form action="<?= url('/admin/instituciones') ?>" method="GET" class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 mb-6">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
        <div class="md:col-span-6">
            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                Buscar por Nombre, RUC o Dominio:
            </label>
            <input type="text"
                   name="search"
                   value="<?= e($search) ?>"
                   placeholder="Ej. IESTP Todas las Artes o 20123456789..."
                   class="w-full min-h-[40px] px-3 py-1.5 rounded-md border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-700">
        </div>
        <div class="md:col-span-4">
            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                Estado de Suscripción B2B:
            </label>
            <select name="estado"
                    class="w-full min-h-[40px] px-3 py-1.5 rounded-md border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-700">
                <option value="">Todas las instituciones</option>
                <option value="vigente" <?= $filtroEstado === 'vigente' ? 'selected' : '' ?>>Vigentes y Activas</option>
                <option value="vencida" <?= $filtroEstado === 'vencida' ? 'selected' : '' ?>>Vencidas o Suspendidas</option>
            </select>
        </div>
        <div class="md:col-span-2 flex gap-2">
            <button type="submit"
                    class="flex-1 min-h-[40px] px-4 rounded-md bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium shadow-sm flex items-center justify-center gap-1.5 transition">
                <span class="material-symbols-outlined text-lg">search</span>
                <span>Filtrar</span>
            </button>
        </div>
    </div>
</form>

<!-- Data Table de Instituciones (Design System 5.5: Zebra-striping even:bg-slate-50, hover:bg-blue-50, máx 15 registros) -->
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-100 border-b border-slate-200 text-xs font-semibold text-slate-700 uppercase tracking-wider">
                    <th class="py-3.5 px-4">ID</th>
                    <th class="py-3.5 px-4">Institución (IESTP)</th>
                    <th class="py-3.5 px-4">RUC (11 dígitos)</th>
                    <th class="py-3.5 px-4">Dominio Correo</th>
                    <th class="py-3.5 px-4">Fin Suscripción</th>
                    <th class="py-3.5 px-4">Programas / Usuarios</th>
                    <th class="py-3.5 px-4">Vigencia B2B</th>
                    <th class="py-3.5 px-4 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-sm">
                <?php
                $hoy = date('Y-m-d');
                $limite30 = date('Y-m-d', strtotime('+30 days'));
                foreach ($instituciones as $inst):
                    $isActivo = (int)$inst['estado'] === 1;
                    $isVencida = !$isActivo || $inst['suscripcion_fin'] < $hoy;
                    $isPorVencer = $isActivo && !$isVencida && $inst['suscripcion_fin'] <= $limite30;
                ?>
                    <tr class="even:bg-slate-50 hover:bg-blue-50 transition">
                        <td class="py-3 px-4 font-semibold text-slate-900">#<?= (int)$inst['id'] ?></td>
                        <td class="py-3 px-4 font-semibold text-slate-900"><?= e($inst['nombre']) ?></td>
                        <td class="py-3 px-4 font-mono text-xs text-slate-700"><?= e($inst['ruc']) ?></td>
                        <td class="py-3 px-4 text-xs text-blue-700 font-medium">@<?= e($inst['dominio_correo']) ?></td>
                        <td class="py-3 px-4 text-slate-700 font-medium">
                            <?= e(date('d/m/Y', strtotime($inst['suscripcion_fin']))) ?>
                        </td>
                        <td class="py-3 px-4 text-xs text-slate-600">
                            <span class="font-semibold text-slate-800"><?= (int)$inst['total_programas'] ?></span> prog. /
                            <span class="font-semibold text-slate-800"><?= (int)$inst['total_usuarios'] ?></span> usu.
                        </td>
                        <td class="py-3 px-4">
                            <?php if ($isVencida): ?>
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-50 text-red-600 border border-red-200">
                                    <span class="material-symbols-outlined text-sm">block</span>
                                    <?= !$isActivo ? 'Suspendida (Soft Delete)' : 'Suscripción Vencida' ?>
                                </span>
                            <?php elseif ($isPorVencer): ?>
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-600 border border-amber-200">
                                    <span class="material-symbols-outlined text-sm">warning</span> Por Vencer
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-600 border border-emerald-200">
                                    <span class="material-symbols-outlined text-sm">check_circle</span> Vigente
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="py-3 px-4 text-right whitespace-nowrap">
                            <!-- Ghost/Text Button (Design System 5.1: text-blue-600) -->
                            <button type="button"
                                    onclick='editInst(<?= json_encode($inst, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'
                                    class="text-blue-600 hover:underline text-xs font-semibold mr-3 inline-flex items-center gap-1">
                                <span class="material-symbols-outlined text-base">edit</span> Editar / Renovar
                            </button>

                            <form action="<?= url('/admin/instituciones/toggle') ?>" method="POST" class="inline">
                                <input type="hidden" name="id" value="<?= (int)$inst['id'] ?>">
                                <button type="submit"
                                        class="text-xs font-semibold <?= $isActivo ? 'text-amber-600 hover:underline' : 'text-emerald-600 hover:underline' ?> inline-flex items-center gap-1">
                                    <span class="material-symbols-outlined text-base"><?= $isActivo ? 'pause_circle' : 'play_circle' ?></span>
                                    <?= $isActivo ? 'Suspender' : 'Reactivar' ?>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Nota de Regla de Negocio HU-04 RN-01 -->
<div class="mt-4 p-3.5 rounded-lg bg-slate-100 border border-slate-300 text-slate-700 flex items-center gap-2.5 text-xs font-medium">
    <span class="material-symbols-outlined text-blue-700 text-lg">gavel</span>
    <span><strong>RN-01 (Bloqueo por Suscripción Vencida):</strong> Toda institución con fecha de suscripción expirada o en estado suspendido bloquea automáticamente el acceso a sus directores y docentes asociados.</span>
</div>

<!-- Modal MD3: Alta y Edición de IESTP (Design System 5.2: backdrop-blur-sm bg-slate-900/50) -->
<div id="instModal" class="hidden fixed inset-0 z-50 backdrop-blur-sm bg-slate-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl border border-slate-200 max-w-lg w-full overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h3 id="instModalTitle" class="text-lg font-semibold text-slate-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-blue-700">domain_add</span>
                Registrar Nueva Institución (IESTP)
            </h3>
            <button type="button" onclick="closeInstModal()" class="text-slate-400 hover:text-slate-700">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <form action="<?= url('/admin/instituciones/save') ?>" method="POST">
            <input type="hidden" name="id" id="inst_id" value="0">
            <div class="p-6 space-y-4 text-sm">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Nombre Oficial del IESTP *</label>
                    <input type="text" name="nombre" id="inst_nombre" required placeholder="Ej. IESTP Todas las Artes"
                           class="w-full min-h-[40px] px-3 py-2 rounded-md border border-slate-300 focus:ring-2 focus:ring-blue-700 focus:outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Número de RUC (11 dígitos) *</label>
                        <input type="text" name="ruc" id="inst_ruc" required maxlength="11" pattern="[0-9]{11}" placeholder="20123456789"
                               class="w-full min-h-[40px] px-3 py-2 rounded-md border border-slate-300 font-mono focus:ring-2 focus:ring-blue-700 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Dominio de Correo *</label>
                        <input type="text" name="dominio_correo" id="inst_dominio" required placeholder="iestp.edu.pe"
                               class="w-full min-h-[40px] px-3 py-2 rounded-md border border-slate-300 focus:ring-2 focus:ring-blue-700 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Fin de Suscripción B2B *</label>
                        <input type="date" name="suscripcion_fin" id="inst_suscripcion" required value="<?= date('Y-m-d', strtotime('+1 year')) ?>"
                               class="w-full min-h-[40px] px-3 py-2 rounded-md border border-slate-300 focus:ring-2 focus:ring-blue-700 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Estado Operativo *</label>
                        <select name="estado" id="inst_estado"
                                class="w-full min-h-[40px] px-3 py-2 rounded-md border border-slate-300 bg-white focus:ring-2 focus:ring-blue-700 focus:outline-none">
                            <option value="1">1 - Activo (Habilitado)</option>
                            <option value="0">0 - Suspendido (Bloqueado)</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="px-6 py-3 bg-slate-50 border-t border-slate-200 flex justify-end gap-2">
                <button type="button" onclick="closeInstModal()"
                        class="min-h-[40px] px-4 rounded-md border border-slate-300 text-slate-700 hover:bg-slate-100 text-sm font-medium transition">
                    Cancelar
                </button>
                <button type="submit"
                        class="min-h-[40px] px-4 rounded-md bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold shadow-sm transition">
                    Guardar Cambios
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openInstModal() {
        document.getElementById('instModalTitle').innerHTML = '<span class="material-symbols-outlined text-blue-700">domain_add</span> Registrar Nueva Institución (IESTP)';
        document.getElementById('inst_id').value = '0';
        document.getElementById('inst_nombre').value = '';
        document.getElementById('inst_ruc').value = '';
        document.getElementById('inst_dominio').value = '';
        document.getElementById('inst_suscripcion').value = '<?= date('Y-m-d', strtotime('+1 year')) ?>';
        document.getElementById('inst_estado').value = '1';
        document.getElementById('instModal').classList.remove('hidden');
    }

    function editInst(data) {
        document.getElementById('instModalTitle').innerHTML = '<span class="material-symbols-outlined text-blue-700">edit_square</span> Editar / Renovar Suscripción IESTP';
        document.getElementById('inst_id').value = data.id;
        document.getElementById('inst_nombre').value = data.nombre;
        document.getElementById('inst_ruc').value = data.ruc;
        document.getElementById('inst_dominio').value = data.dominio_correo;
        document.getElementById('inst_suscripcion').value = data.suscripcion_fin;
        document.getElementById('inst_estado').value = data.estado;
        document.getElementById('instModal').classList.remove('hidden');
    }

    function closeInstModal() {
        document.getElementById('instModal').classList.add('hidden');
    }
</script>
