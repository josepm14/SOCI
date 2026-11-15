<!-- Encabezado de Asignación de Programas a Docentes (Fiel al Mockup 14.4 / HU-07) -->
<div class="flex items-start gap-3 mb-6">
    <div class="w-11 h-11 rounded-full bg-slate-900 text-white flex items-center justify-center shrink-0 shadow-sm">
        <span class="material-symbols-outlined text-2xl">groups</span>
    </div>
    <div>
        <h1 class="text-2xl font-semibold text-slate-900">Asignación de Programas a Docentes</h1>
        <p class="text-sm text-slate-600">Vincula a los docentes con sus programas de estudio y unidades didácticas por semestre lectivo (HU-07)</p>
    </div>
</div>

<!-- Barra Superior de Búsqueda (Mockup 14.4: Programa de Estudio, Docente y Botón Buscar) -->
<form action="<?= url('/director/asignacion') ?>" method="GET" class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 sm:p-5 mb-6">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
        <div class="md:col-span-5">
            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                Programa de Estudio
            </label>
            <select name="programa_id"
                    class="w-full min-h-[40px] px-3 py-1.5 rounded-md border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-700">
                <option value="0">Seleccione un programa (Todos)</option>
                <?php foreach ($programas as $p): ?>
                    <option value="<?= (int)$p['id'] ?>" <?= $programaFiltro === (int)$p['id'] ? 'selected' : '' ?>>
                        <?= e($p['nombre_programa']) ?> (<?= e($p['codigo_cnof']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="md:col-span-5">
            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                Docente
            </label>
            <select name="docente_id"
                    class="w-full min-h-[40px] px-3 py-1.5 rounded-md border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-700">
                <option value="0">Buscar docente... (Todos)</option>
                <?php foreach ($docentes as $d): ?>
                    <option value="<?= (int)$d['id'] ?>" <?= $docenteFiltro === (int)$d['id'] ? 'selected' : '' ?>>
                        <?= e($d['nombre']) ?> — <?= e($d['email']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="md:col-span-2 flex gap-2">
            <button type="submit"
                    class="flex-1 min-h-[40px] px-4 rounded-md bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium shadow-sm flex items-center justify-center gap-1.5 transition">
                <span class="material-symbols-outlined text-lg">search</span>
                <span>Buscar</span>
            </button>
        </div>
    </div>
</form>

<!-- Vista Central Dividida en 2 Paneles (Mockup 14.4: Izquierda "Programas de Estudio" | Derecha "Docentes Disponibles") -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-6">
    <!-- Panel Izquierdo: Programas de Estudio (4 columnas) -->
    <div class="lg:col-span-4 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-center gap-2">
            <span class="material-symbols-outlined text-blue-700">school</span>
            <h2 class="text-base font-semibold text-slate-800">Programas de Estudio</h2>
        </div>
        <div class="p-3 space-y-1">
            <?php foreach ($programas as $p):
                $isSelected = ($programaFiltro === (int)$p['id']) || ($programaFiltro === 0 && $p === reset($programas));
            ?>
                <a href="<?= url('/director/asignacion?programa_id=' . (int)$p['id']) ?>"
                   class="px-3.5 py-2.5 rounded-lg flex items-center justify-between text-sm font-semibold transition <?= $isSelected ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'text-slate-700 hover:bg-slate-100' ?>">
                    <span class="uppercase tracking-wide text-xs"><?= e($p['nombre_programa']) ?></span>
                    <span class="text-xs px-2 py-0.5 rounded-full bg-white border border-slate-200 text-slate-600">
                        <?= (int)$p['total_unidades'] ?> U.D.
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Panel Derecho: Docentes Disponibles (8 columnas - Mockup 14.4) -->
    <div class="lg:col-span-8 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-blue-700">person_check</span>
                <h2 class="text-base font-semibold text-slate-800">Docentes Disponibles</h2>
            </div>
            <span class="text-xs text-slate-500">RN-02: Solo docentes activos reciben asignación</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-100 border-b border-slate-200 text-xs font-semibold text-slate-700 uppercase tracking-wider">
                        <th class="py-3 px-4">N°</th>
                        <th class="py-3 px-4">Nombre Completo</th>
                        <th class="py-3 px-4">Correo Electrónico</th>
                        <th class="py-3 px-4">Estado</th>
                        <th class="py-3 px-4 text-right">Autorización</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    <?php foreach ($docentes as $idx => $doc):
                        $isActivo = (int)$doc['estado'] === 1;
                    ?>
                        <tr class="even:bg-slate-50 hover:bg-blue-50 transition">
                            <td class="py-2.5 px-4 font-semibold text-slate-900"><?= $idx + 1 ?></td>
                            <td class="py-2.5 px-4 font-medium text-slate-900"><?= e($doc['nombre']) ?></td>
                            <td class="py-2.5 px-4 text-slate-600"><?= e($doc['email']) ?></td>
                            <td class="py-2.5 px-4">
                                <?php if ($isActivo): ?>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-600 border border-emerald-200">
                                        <span class="material-symbols-outlined text-sm">check_circle</span> Activo
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-600 border border-amber-200">
                                        <span class="material-symbols-outlined text-sm">pending</span> Inactivo
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="py-2.5 px-4 text-right">
                                <form action="<?= url('/director/asignacion/toggle-docente') ?>" method="POST" class="inline">
                                    <input type="hidden" name="usuario_id" value="<?= (int)$doc['id'] ?>">
                                    <button type="submit"
                                            class="text-xs font-semibold <?= $isActivo ? 'text-amber-600 hover:underline' : 'text-emerald-600 hover:underline' ?>">
                                        <?= $isActivo ? 'Suspender' : 'Autorizar Docente' ?>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Tabla Inferior: Asignación de Unidades Didácticas con Chips Azules (Mockup 14.4) -->
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h2 class="text-lg font-semibold text-slate-800 flex items-center gap-2">
            <span class="material-symbols-outlined text-blue-700">link</span>
            Asignación de Unidades Didácticas
        </h2>
        <button type="button"
                onclick="document.getElementById('assignModal').classList.remove('hidden')"
                class="min-h-[40px] px-4 rounded-md bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold shadow-sm flex items-center gap-1.5 transition">
            <span class="material-symbols-outlined text-lg">add</span>
            <span>+ Asignar Docente</span>
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-100 border-b border-slate-200 text-xs font-semibold text-slate-700 uppercase tracking-wider">
                    <th class="py-3.5 px-4">N°</th>
                    <th class="py-3.5 px-4">Docente</th>
                    <th class="py-3.5 px-4">Programa de Estudio</th>
                    <th class="py-3.5 px-4">Semestre</th>
                    <th class="py-3.5 px-4">Unidades Didácticas Asignadas</th>
                    <th class="py-3.5 px-4 text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-sm">
                <?php if (empty($asignaciones)): ?>
                    <tr>
                        <td colspan="6" class="py-8 px-4 text-center text-slate-500">
                            No hay asignaciones registradas para los filtros seleccionados.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($asignaciones as $idx => $asig): ?>
                        <tr class="even:bg-slate-50 hover:bg-blue-50 transition">
                            <td class="py-3.5 px-4 font-semibold text-slate-900"><?= $idx + 1 ?></td>
                            <td class="py-3.5 px-4">
                                <span class="font-semibold text-slate-900 block"><?= e($asig['docente_nombre']) ?></span>
                                <span class="text-xs text-slate-500"><?= e($asig['docente_email']) ?></span>
                            </td>
                            <td class="py-3.5 px-4 font-medium text-slate-800"><?= e($asig['nombre_programa']) ?></td>
                            <td class="py-3.5 px-4 font-mono text-xs font-semibold text-slate-700"><?= e($asig['semestre']) ?></td>
                            <td class="py-3.5 px-4">
                                <div class="flex flex-wrap gap-2">
                                    <?php foreach ($asig['unidades'] as $ud): ?>
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                            <span><?= e($ud['unidad_nombre']) ?></span>
                                            <?php if ($ud['docs_aprobados'] === 0): ?>
                                                <form action="<?= url('/director/asignacion/remove') ?>" method="POST" class="inline">
                                                    <input type="hidden" name="asignacion_id" value="<?= (int)$ud['asignacion_id'] ?>">
                                                    <button type="submit" title="Retirar unidad didáctica" class="text-blue-400 hover:text-red-600 ml-1">
                                                        <span class="material-symbols-outlined text-sm">close</span>
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <span title="Posee sílabo/documentos aprobados" class="material-symbols-outlined text-emerald-600 text-sm">lock</span>
                                            <?php endif; ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <button type="button"
                                        onclick="preselectDocente(<?= (int)$asig['usuario_id'] ?>, '<?= e($asig['semestre']) ?>')"
                                        title="Agregar más unidades didácticas a este docente"
                                        class="inline-flex items-center justify-center w-8 h-8 rounded-md border border-slate-300 bg-white text-slate-700 hover:bg-blue-50 hover:text-blue-700 transition">
                                    <span class="material-symbols-outlined text-lg">edit</span>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Nota Informativa Inferior (Mockup 14.4 / HU-07 RN-01) -->
<div class="mt-4 p-3.5 rounded-lg bg-slate-100 border border-slate-300 text-slate-700 flex items-center gap-2.5 text-xs font-medium">
    <span class="material-symbols-outlined text-blue-700 text-lg">info</span>
    <span>Un docente solo podrá visualizar y generar sílabos/sesiones para los programas y unidades didácticas que se le hayan asignado.</span>
</div>

<!-- Modal MD3: Vincular Docente -> Unidad Didáctica (Design System 5.2) -->
<div id="assignModal" class="hidden fixed inset-0 z-50 backdrop-blur-sm bg-slate-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl border border-slate-200 max-w-lg w-full overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h3 class="text-lg font-semibold text-slate-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-blue-700">assignment_ind</span>
                Asignar Unidad(es) Didáctica(s) a Docente
            </h3>
            <button type="button" onclick="document.getElementById('assignModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-700">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <form action="<?= url('/director/asignacion/store') ?>" method="POST">
            <div class="p-6 space-y-4 text-sm">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Docente Activo Autorizado (RN-02) *</label>
                    <select name="usuario_id" id="modal_usuario_id" required
                            class="w-full min-h-[40px] px-3 py-2 rounded-md border border-slate-300 bg-white focus:ring-2 focus:ring-blue-700 focus:outline-none">
                        <?php foreach ($docentes as $d): ?>
                            <?php if ((int)$d['estado'] === 1): ?>
                                <option value="<?= (int)$d['id'] ?>"><?= e($d['nombre']) ?> (<?= e($d['email']) ?>)</option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Semestre Lectivo *</label>
                    <select name="semestre" id="modal_semestre" required
                            class="w-full min-h-[40px] px-3 py-2 rounded-md border border-slate-300 bg-white focus:ring-2 focus:ring-blue-700 focus:outline-none">
                        <option value="2025-II">2025-II (Activo)</option>
                        <option value="2026-I">2026-I</option>
                        <option value="2026-II">2026-II</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1.5">
                        Selecciona las Unidades Didácticas a Vincular *
                    </label>
                    <div class="max-h-56 overflow-y-auto border border-slate-300 rounded-lg divide-y divide-slate-200 p-2 bg-slate-50">
                        <?php foreach ($unidades as $u): ?>
                            <label class="flex items-start gap-2.5 p-2 hover:bg-blue-50 rounded cursor-pointer">
                                <input type="checkbox" name="unidades_ids[]" value="<?= (int)$u['id'] ?>"
                                       class="mt-1 rounded border-slate-300 text-blue-700 focus:ring-blue-700">
                                <div>
                                    <span class="font-semibold text-slate-900 block"><?= e($u['nombre']) ?></span>
                                    <span class="text-xs text-slate-500">
                                        <?= e($u['nombre_programa']) ?> | <?= (int)$u['creditos'] ?> crd. / <?= (int)$u['horas'] ?> hrs.
                                    </span>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="px-6 py-3 bg-slate-50 border-t border-slate-200 flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('assignModal').classList.add('hidden')"
                        class="min-h-[40px] px-4 rounded-md border border-slate-300 text-slate-700 hover:bg-slate-100 text-sm font-medium">
                    Cancelar
                </button>
                <button type="submit"
                        class="min-h-[40px] px-4 rounded-md bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold shadow-sm">
                    Vincular Docente
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function preselectDocente(usuarioId, semestre) {
        document.getElementById('modal_usuario_id').value = usuarioId;
        document.getElementById('modal_semestre').value = semestre;
        document.getElementById('assignModal').classList.remove('hidden');
    }
</script>
