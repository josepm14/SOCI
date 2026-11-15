<!-- Encabezado del Módulo de Usuarios y CRUDs con Soft Delete (HU-05 y Design System) -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div class="flex items-start gap-3">
        <div class="w-11 h-11 rounded-full bg-blue-700 text-white flex items-center justify-center shrink-0 shadow-sm">
            <span class="material-symbols-outlined text-2xl">group</span>
        </div>
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Administración de Usuarios y CRUDs Base</h1>
            <p class="text-sm text-slate-600">Gestión integral con protección de historial académico mediante Baja Lógica / Soft Delete (HU-05)</p>
        </div>
    </div>

    <button type="button"
            onclick="openUserModal()"
            class="min-h-[40px] px-4 rounded-md bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold shadow-sm flex items-center gap-2 transition">
        <span class="material-symbols-outlined text-lg">person_add</span>
        <span>+ Nuevo Registro</span>
    </button>
</div>

<!-- Alerta In-page de Error -->
<?php if (!empty($errorModal)): ?>
    <div role="alert" class="mb-6 p-4 rounded-md bg-red-50 border border-red-200 text-red-700 flex items-start gap-2.5 text-sm">
        <span class="material-symbols-outlined text-red-600 text-xl shrink-0">error</span>
        <div>
            <span class="font-semibold block">Error en validación de registro CRUD</span>
            <span><?= e($errorModal) ?></span>
        </div>
    </div>
<?php endif; ?>

<!-- Barra de Búsqueda y Filtrado (HU-05 Escenario 3) -->
<form action="<?= url('/admin/usuarios') ?>" method="GET" class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 mb-6">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
        <div class="md:col-span-4">
            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Buscar Usuario:</label>
            <input type="text" name="search" value="<?= e($filters['search'] ?? '') ?>" placeholder="Nombre o correo electrónico..."
                   class="w-full min-h-[40px] px-3 py-1.5 rounded-md border border-slate-300 text-sm focus:ring-2 focus:ring-blue-700 focus:outline-none">
        </div>
        <div class="md:col-span-3">
            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Institución (IESTP):</label>
            <select name="institucion_id" class="w-full min-h-[40px] px-3 py-1.5 rounded-md border border-slate-300 bg-white text-sm">
                <option value="">Todas las instituciones</option>
                <?php foreach ($instituciones as $inst): ?>
                    <option value="<?= (int)$inst['id'] ?>" <?= ((string)($filters['institucion_id'] ?? '') === (string)$inst['id']) ? 'selected' : '' ?>>
                        <?= e($inst['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Rol RBAC:</label>
            <select name="rol_id" class="w-full min-h-[40px] px-3 py-1.5 rounded-md border border-slate-300 bg-white text-sm">
                <option value="">Todos</option>
                <?php foreach ($roles as $r): ?>
                    <option value="<?= (int)$r['id'] ?>" <?= ((string)($filters['rol_id'] ?? '') === (string)$r['id']) ? 'selected' : '' ?>>
                        <?= e($r['nombre_rol']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Estado:</label>
            <select name="estado" class="w-full min-h-[40px] px-3 py-1.5 rounded-md border border-slate-300 bg-white text-sm">
                <option value="">Todos</option>
                <option value="1" <?= (($filters['estado'] ?? '') === '1') ? 'selected' : '' ?>>Activo</option>
                <option value="0" <?= (($filters['estado'] ?? '') === '0') ? 'selected' : '' ?>>Inactivo (Soft Delete)</option>
            </select>
        </div>
        <div class="md:col-span-1">
            <button type="submit" class="w-full min-h-[40px] rounded-md bg-blue-700 hover:bg-blue-800 text-white flex items-center justify-center shadow-sm transition">
                <span class="material-symbols-outlined">search</span>
            </button>
        </div>
    </div>
</form>

<!-- Data Table de Usuarios (Design System 5.5: Zebra-striping even:bg-slate-50, hover:bg-blue-50, máx 15 registros) -->
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-100 border-b border-slate-200 text-xs font-semibold text-slate-700 uppercase tracking-wider">
                    <th class="py-3.5 px-4">ID</th>
                    <th class="py-3.5 px-4">Nombre Completo</th>
                    <th class="py-3.5 px-4">Correo Institucional</th>
                    <th class="py-3.5 px-4">Institución (IESTP)</th>
                    <th class="py-3.5 px-4">Rol RBAC</th>
                    <th class="py-3.5 px-4">Historial Ligado</th>
                    <th class="py-3.5 px-4">Estado</th>
                    <th class="py-3.5 px-4 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-sm">
                <?php foreach ($usuarios as $u):
                    $isActivo = (int)$u['estado'] === 1;
                ?>
                    <tr class="even:bg-slate-50 hover:bg-blue-50 transition">
                        <td class="py-3 px-4 font-semibold text-slate-900">#<?= (int)$u['id'] ?></td>
                        <td class="py-3 px-4 font-semibold text-slate-900"><?= e($u['nombre']) ?></td>
                        <td class="py-3 px-4 text-slate-700"><?= e($u['email']) ?></td>
                        <td class="py-3 px-4 text-slate-600"><?= e($u['institucion_nombre']) ?></td>
                        <td class="py-3 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                <?= e($u['nombre_rol']) ?>
                            </span>
                        </td>
                        <td class="py-3 px-4 text-xs text-slate-600">
                            <?= (int)$u['total_asignaciones'] ?> U.D. / <?= (int)$u['total_logs'] ?> logs
                        </td>
                        <td class="py-3 px-4">
                            <?php if ($isActivo): ?>
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-600 border border-emerald-200">
                                    <span class="material-symbols-outlined text-sm">check_circle</span> Activo
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-600 border border-amber-200">
                                    <span class="material-symbols-outlined text-sm">history</span> Inactivo (Soft Delete)
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="py-3 px-4 text-right whitespace-nowrap">
                            <button type="button"
                                    onclick='editUser(<?= json_encode([
                                        "id" => $u["id"],
                                        "institucion_id" => $u["institucion_id"],
                                        "rol_id" => $u["rol_id"],
                                        "nombre" => $u["nombre"],
                                        "email" => $u["email"],
                                        "estado" => $u["estado"]
                                    ], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'
                                    class="text-blue-600 hover:underline text-xs font-semibold mr-3 inline-flex items-center gap-1">
                                <span class="material-symbols-outlined text-base">edit</span> Editar
                            </button>

                            <?php if ((int)$u['id'] !== (int)$user['id']): ?>
                                <form action="<?= url('/admin/usuarios/toggle') ?>" method="POST" class="inline">
                                    <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                                    <button type="submit"
                                            class="text-xs font-semibold <?= $isActivo ? 'text-red-600 hover:underline' : 'text-emerald-600 hover:underline' ?> inline-flex items-center gap-1">
                                        <span class="material-symbols-outlined text-base"><?= $isActivo ? 'person_off' : 'person_check' ?></span>
                                        <?= $isActivo ? 'Dar de Baja (Soft Delete)' : 'Reactivar' ?>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Banner Informativo de Regla de Negocio HU-05 RN-01 -->
<div class="mt-4 p-3.5 rounded-lg bg-slate-100 border border-slate-300 text-slate-700 flex items-center gap-2.5 text-xs font-medium">
    <span class="material-symbols-outlined text-blue-700 text-lg">shield_lock</span>
    <span><strong>RN-01 (Soft Delete):</strong> No se elimina físicamente en cascada ningún registro que tenga historial académico o bitácora ligada; la baja lógica actualiza el estado a inactivo conservando la trazabilidad.</span>
</div>

<!-- Modal MD3: Crear / Editar Usuario (Design System 5.2) -->
<div id="userModal" class="hidden fixed inset-0 z-50 backdrop-blur-sm bg-slate-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl border border-slate-200 max-w-lg w-full overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h3 id="userModalTitle" class="text-lg font-semibold text-slate-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-blue-700">person_add</span>
                Registrar Nuevo Usuario
            </h3>
            <button type="button" onclick="closeUserModal()" class="text-slate-400 hover:text-slate-700">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <form action="<?= url('/admin/usuarios/save') ?>" method="POST">
            <input type="hidden" name="id" id="u_id" value="0">
            <div class="p-6 space-y-4 text-sm">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Nombre y Apellidos *</label>
                    <input type="text" name="nombre" id="u_nombre" required placeholder="Ej. Jorge Sánchez Díaz"
                           class="w-full min-h-[40px] px-3 py-2 rounded-md border border-slate-300 focus:ring-2 focus:ring-blue-700 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Correo Electrónico Institucional *</label>
                    <input type="email" name="email" id="u_email" required placeholder="jorge.sanchez@iestp.edu.pe"
                           class="w-full min-h-[40px] px-3 py-2 rounded-md border border-slate-300 focus:ring-2 focus:ring-blue-700 focus:outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Institución (IESTP) *</label>
                        <select name="institucion_id" id="u_institucion" required
                                class="w-full min-h-[40px] px-3 py-2 rounded-md border border-slate-300 bg-white focus:ring-2 focus:ring-blue-700 focus:outline-none">
                            <?php foreach ($instituciones as $inst): ?>
                                <option value="<?= (int)$inst['id'] ?>"><?= e($inst['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Rol RBAC *</label>
                        <select name="rol_id" id="u_rol" required
                                class="w-full min-h-[40px] px-3 py-2 rounded-md border border-slate-300 bg-white focus:ring-2 focus:ring-blue-700 focus:outline-none">
                            <?php foreach ($roles as $r): ?>
                                <option value="<?= (int)$r['id'] ?>"><?= e($r['nombre_rol']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">
                            Contraseña (Bcrypt ≥ 8 caract.) <span id="passReqLabel">*</span>
                        </label>
                        <input type="password" name="password" id="u_password" minlength="8" placeholder="Mínimo 8 caracteres"
                               class="w-full min-h-[40px] px-3 py-2 rounded-md border border-slate-300 focus:ring-2 focus:ring-blue-700 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Estado *</label>
                        <select name="estado" id="u_estado"
                                class="w-full min-h-[40px] px-3 py-2 rounded-md border border-slate-300 bg-white focus:ring-2 focus:ring-blue-700 focus:outline-none">
                            <option value="1">1 - Activo</option>
                            <option value="0">0 - Inactivo (Soft Delete)</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="px-6 py-3 bg-slate-50 border-t border-slate-200 flex justify-end gap-2">
                <button type="button" onclick="closeUserModal()"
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
    function openUserModal() {
        document.getElementById('userModalTitle').innerHTML = '<span class="material-symbols-outlined text-blue-700">person_add</span> Registrar Nuevo Usuario';
        document.getElementById('u_id').value = '0';
        document.getElementById('u_nombre').value = '';
        document.getElementById('u_email').value = '';
        document.getElementById('u_password').value = '';
        document.getElementById('u_password').required = true;
        document.getElementById('passReqLabel').textContent = '*';
        document.getElementById('u_estado').value = '1';
        document.getElementById('userModal').classList.remove('hidden');
    }

    function editUser(u) {
        document.getElementById('userModalTitle').innerHTML = '<span class="material-symbols-outlined text-blue-700">manage_accounts</span> Editar Usuario #' + u.id;
        document.getElementById('u_id').value = u.id;
        document.getElementById('u_nombre').value = u.nombre;
        document.getElementById('u_email').value = u.email;
        document.getElementById('u_institucion').value = u.institucion_id;
        document.getElementById('u_rol').value = u.rol_id;
        document.getElementById('u_password').value = '';
        document.getElementById('u_password').required = false;
        document.getElementById('passReqLabel').textContent = '(Opcional)';
        document.getElementById('u_estado').value = u.estado;
        document.getElementById('userModal').classList.remove('hidden');
    }

    function closeUserModal() {
        document.getElementById('userModal').classList.add('hidden');
    }
</script>
