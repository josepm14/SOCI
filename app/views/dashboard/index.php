<!-- Encabezado del Dashboard según Rol (Design System Sección 3: H1 24px semibold slate-900) -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-semibold text-slate-900 flex items-center gap-2.5">
            <span class="material-symbols-outlined text-blue-700 text-3xl">dashboard</span>
            Panel de Control — <?= e($user['rol']) ?>
        </h1>
        <p class="text-sm text-slate-600 mt-0.5">
            Institución activa: <strong><?= e($user['institucion_nombre']) ?></strong> (RUC: <?= e($user['institucion_ruc']) ?> | Vigencia B2B: <?= e(date('d/m/Y', strtotime($user['suscripcion_fin']))) ?>)
        </p>
    </div>
    <div class="flex items-center gap-2">
        <?php if ($user['rol'] === 'Administrador'): ?>
            <a href="<?= url('/admin/auditoria') ?>"
               class="min-h-[40px] px-4 rounded-md bg-white border border-slate-300 text-slate-700 hover:bg-slate-100 text-sm font-medium flex items-center gap-2 transition">
                <span class="material-symbols-outlined text-lg">verified_user</span>
                Ver Bitácora
            </a>
            <a href="<?= url('/admin/backups') ?>"
               class="min-h-[40px] px-4 rounded-md bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium shadow-sm flex items-center gap-2 transition">
                <span class="material-symbols-outlined text-lg">backup</span>
                Gestionar Backups SQL
            </a>
        <?php endif; ?>
    </div>
</div>

<?php if ($user['rol'] === 'Administrador'): ?>
    <!-- Tarjetas de Métricas del Administrador Global -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        <a href="<?= url('/admin/instituciones') ?>" class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm hover:border-blue-400 transition group">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 group-hover:text-blue-700">IESTP Activos</span>
                <span class="material-symbols-outlined text-blue-700 bg-blue-50 p-2 rounded-lg">domain</span>
            </div>
            <p class="text-2xl font-bold text-slate-900 mt-2"><?= (int)$stats['instituciones_activas'] ?></p>
            <p class="text-xs text-blue-600 font-medium mt-1 flex items-center gap-1">
                Suscripciones B2B (HU-04) <span class="material-symbols-outlined text-sm">arrow_forward</span>
            </p>
        </a>

        <a href="<?= url('/admin/usuarios') ?>" class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm hover:border-blue-400 transition group">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 group-hover:text-blue-700">Usuarios Activos</span>
                <span class="material-symbols-outlined text-blue-700 bg-blue-50 p-2 rounded-lg">group</span>
            </div>
            <p class="text-2xl font-bold text-slate-900 mt-2"><?= (int)$stats['usuarios_activos'] ?></p>
            <p class="text-xs text-blue-600 font-medium mt-1 flex items-center gap-1">
                CRUDs Soft Delete (HU-05) <span class="material-symbols-outlined text-sm">arrow_forward</span>
            </p>
        </a>

        <a href="<?= url('/repositorio') ?>" class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm hover:border-blue-400 transition group">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 group-hover:text-blue-700">Docs Académicos</span>
                <span class="material-symbols-outlined text-emerald-600 bg-emerald-50 p-2 rounded-lg">auto_awesome</span>
            </div>
            <p class="text-2xl font-bold text-slate-900 mt-2"><?= (int)$stats['documentos_generados'] ?></p>
            <p class="text-xs text-blue-600 font-medium mt-1 flex items-center gap-1">
                Repositorio (HU-11) <span class="material-symbols-outlined text-sm">arrow_forward</span>
            </p>
        </a>

        <a href="<?= url('/admin/auditoria') ?>" class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm hover:border-blue-400 transition group">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 group-hover:text-blue-700">Eventos Auditados</span>
                <span class="material-symbols-outlined text-blue-700 bg-blue-50 p-2 rounded-lg">policy</span>
            </div>
            <p class="text-2xl font-bold text-slate-900 mt-2"><?= (int)$stats['total_logs'] ?></p>
            <p class="text-xs text-blue-600 font-medium mt-1 flex items-center gap-1">
                Ir a Bitácora (HU-02) <span class="material-symbols-outlined text-sm">arrow_forward</span>
            </p>
        </a>

        <a href="<?= url('/admin/backups') ?>" class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm hover:border-blue-400 transition group">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 group-hover:text-blue-700">Backups SQL</span>
                <span class="material-symbols-outlined text-emerald-600 bg-emerald-50 p-2 rounded-lg">database</span>
            </div>
            <p class="text-2xl font-bold text-slate-900 mt-2"><?= (int)$stats['total_backups'] ?></p>
            <p class="text-xs text-blue-600 font-medium mt-1 flex items-center gap-1">
                Descargar SQL (HU-03) <span class="material-symbols-outlined text-sm">arrow_forward</span>
            </p>
        </a>
    </div>

    <!-- Vista Rápida de Últimos Eventos de Auditoría (Data Table Zebra-Striped - Design System 5.5) -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold text-slate-800">Actividad Reciente en Bitácora de Auditoría (HU-02)</h2>
                <p class="text-xs text-slate-500">Últimos 5 eventos registrados de forma inmutable en el sistema</p>
            </div>
            <a href="<?= url('/admin/auditoria') ?>" class="text-blue-600 hover:underline text-sm font-medium flex items-center gap-1">
                Ver bitácora completa
                <span class="material-symbols-outlined text-base">open_in_new</span>
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-100 border-b border-slate-200 text-xs font-semibold text-slate-700 uppercase tracking-wider">
                        <th class="py-3 px-4">N°</th>
                        <th class="py-3 px-4">Fecha y Hora</th>
                        <th class="py-3 px-4">Usuario</th>
                        <th class="py-3 px-4">IP</th>
                        <th class="py-3 px-4">Acción</th>
                        <th class="py-3 px-4">Detalle</th>
                        <th class="py-3 px-4">Módulo</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    <?php foreach ($recentLogs as $log): ?>
                        <tr class="even:bg-slate-50 hover:bg-blue-50 transition">
                            <td class="py-3 px-4 font-semibold text-slate-900"><?= (int)$log['id'] ?></td>
                            <td class="py-3 px-4 text-slate-600"><?= e(date('d/m/Y H:i:s', strtotime($log['timestamp']))) ?></td>
                            <td class="py-3 px-4 font-medium text-slate-800"><?= e($log['usuario_email']) ?></td>
                            <td class="py-3 px-4 font-mono text-xs text-slate-600"><?= e($log['ip_address']) ?></td>
                            <td class="py-3 px-4 text-slate-800"><?= e($log['accion']) ?></td>
                            <td class="py-3 px-4 text-slate-600"><?= e($log['detalle']) ?></td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700 border border-slate-200">
                                    <?= e($log['modulo']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php elseif ($user['rol'] === 'Director'): ?>
    <!-- Dashboard para el Rol Director -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <a href="<?= url('/director/cnof') ?>" class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm hover:border-blue-400 transition group">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 group-hover:text-blue-700">Programas CNOF</span>
                <span class="material-symbols-outlined text-blue-700 bg-blue-50 p-2 rounded-lg">school</span>
            </div>
            <p class="text-2xl font-bold text-slate-900 mt-2"><?= (int)$stats['programas_cnof'] ?></p>
            <p class="text-xs text-blue-600 font-medium mt-1 flex items-center gap-1">
                Cargar Plan CNOF (HU-06) <span class="material-symbols-outlined text-sm">arrow_forward</span>
            </p>
        </a>

        <a href="<?= url('/director/cnof') ?>" class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm hover:border-blue-400 transition group">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 group-hover:text-blue-700">Unidades Didácticas</span>
                <span class="material-symbols-outlined text-blue-700 bg-blue-50 p-2 rounded-lg">menu_book</span>
            </div>
            <p class="text-2xl font-bold text-slate-900 mt-2"><?= (int)$stats['unidades_didacticas'] ?></p>
            <p class="text-xs text-slate-500 mt-1">Con contexto estricto CNOF</p>
        </a>

        <a href="<?= url('/director/asignacion') ?>" class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm hover:border-blue-400 transition group">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 group-hover:text-blue-700">Docentes Activos</span>
                <span class="material-symbols-outlined text-emerald-600 bg-emerald-50 p-2 rounded-lg">assignment_ind</span>
            </div>
            <p class="text-2xl font-bold text-slate-900 mt-2"><?= (int)$stats['docentes_activos'] ?></p>
            <p class="text-xs text-blue-600 font-medium mt-1 flex items-center gap-1">
                Asignar Unidades (HU-07) <span class="material-symbols-outlined text-sm">arrow_forward</span>
            </p>
        </a>

        <a href="<?= url('/repositorio') ?>" class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm hover:border-blue-400 transition group">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 group-hover:text-blue-700">Documentos Aprobados</span>
                <span class="material-symbols-outlined text-emerald-600 bg-emerald-50 p-2 rounded-lg">task_alt</span>
            </div>
            <p class="text-2xl font-bold text-slate-900 mt-2"><?= (int)$stats['documentos_aprobados'] ?></p>
            <p class="text-xs text-blue-600 font-medium mt-1 flex items-center gap-1">
                Abrir Repositorio (HU-11) <span class="material-symbols-outlined text-sm">arrow_forward</span>
            </p>
        </a>
    </div>

<?php else: ?>
    <!-- Dashboard para el Rol Docente (HU-07 RN-01: solo visualiza las Unidades Didácticas asignadas) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Unidades Asignadas</span>
                <span class="material-symbols-outlined text-blue-700 bg-blue-50 p-2 rounded-lg">school</span>
            </div>
            <p class="text-2xl font-bold text-slate-900 mt-2"><?= (int)$stats['cursos_asignados'] ?></p>
            <p class="text-xs text-slate-500 mt-1">Semestre lectivo activo</p>
        </div>

        <a href="<?= url('/docente/silabo') ?>" class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm hover:border-blue-400 transition group">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 group-hover:text-blue-700">Sílabos IA (HU-08)</span>
                <span class="material-symbols-outlined text-blue-700 bg-blue-50 p-2 rounded-lg">smart_toy</span>
            </div>
            <p class="text-2xl font-bold text-slate-900 mt-2"><?= (int)$stats['silabos'] ?></p>
            <p class="text-xs text-blue-600 font-medium mt-1 flex items-center gap-1">
                Abrir Workspace Sílabo <span class="material-symbols-outlined text-sm">arrow_forward</span>
            </p>
        </a>

        <a href="<?= url('/docente/sesion') ?>" class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm hover:border-blue-400 transition group">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 group-hover:text-blue-700">Sesiones IA (HU-09)</span>
                <span class="material-symbols-outlined text-blue-700 bg-blue-50 p-2 rounded-lg">auto_awesome</span>
            </div>
            <p class="text-2xl font-bold text-slate-900 mt-2"><?= (int)$stats['sesiones'] ?></p>
            <p class="text-xs text-blue-600 font-medium mt-1 flex items-center gap-1">
                Abrir Workspace Sesiones <span class="material-symbols-outlined text-sm">arrow_forward</span>
            </p>
        </a>

        <a href="<?= url('/docente/evaluacion') ?>" class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm hover:border-blue-400 transition group">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 group-hover:text-blue-700">Instrumentos (HU-10)</span>
                <span class="material-symbols-outlined text-emerald-600 bg-emerald-50 p-2 rounded-lg">rule</span>
            </div>
            <p class="text-2xl font-bold text-slate-900 mt-2"><?= (int)$stats['instrumentos'] ?></p>
            <p class="text-xs text-blue-600 font-medium mt-1 flex items-center gap-1">
                Rúbricas y Listas (20 pts) <span class="material-symbols-outlined text-sm">arrow_forward</span>
            </p>
        </a>
    </div>

    <!-- Tabla de Unidades Didácticas Asignadas al Docente -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <h2 class="text-lg font-semibold text-slate-800">Mis Unidades Didácticas Asignadas</h2>
            <p class="text-xs text-slate-500">Unidades autorizadas por Dirección Académica para la generación asistida con IA</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-100 border-b border-slate-200 text-xs font-semibold text-slate-700 uppercase tracking-wider">
                        <th class="py-3 px-4">Programa de Estudios</th>
                        <th class="py-3 px-4">Código CNOF</th>
                        <th class="py-3 px-4">Unidad Didáctica</th>
                        <th class="py-3 px-4">Semestre</th>
                        <th class="py-3 px-4">Créditos / Horas</th>
                        <th class="py-3 px-4">Estado Sílabo</th>
                        <th class="py-3 px-4 text-right">Copilotaje IA</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    <?php foreach ($assignedUnits as $unit): ?>
                        <tr class="even:bg-slate-50 hover:bg-blue-50 transition">
                            <td class="py-3 px-4 font-medium text-slate-900"><?= e($unit['nombre_programa']) ?></td>
                            <td class="py-3 px-4 font-mono text-xs text-slate-600"><?= e($unit['codigo_cnof']) ?></td>
                            <td class="py-3 px-4 font-semibold text-blue-700"><?= e($unit['unidad_nombre']) ?></td>
                            <td class="py-3 px-4 text-slate-600"><?= e($unit['semestre']) ?></td>
                            <td class="py-3 px-4 text-slate-600"><?= (int)$unit['creditos'] ?> crd. / <?= (int)$unit['horas'] ?> hrs.</td>
                            <td class="py-3 px-4">
                                <?php if ((int)$unit['tiene_silabo'] > 0): ?>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="material-symbols-outlined text-sm">check_circle</span> Aprobado
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                        <span class="material-symbols-outlined text-sm">pending</span> Pendiente
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="<?= url('/docente/silabo?du_id=' . (int)$unit['docente_unidad_id']) ?>"
                                       class="px-2.5 py-1 rounded bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-xs font-semibold">
                                        Sílabo (HU-08)
                                    </a>
                                    <a href="<?= url('/docente/sesion?du_id=' . (int)$unit['docente_unidad_id']) ?>"
                                       class="px-2.5 py-1 rounded bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-semibold">
                                        Sesión (HU-09)
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
