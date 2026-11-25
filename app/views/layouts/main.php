<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'SOCI — Plataforma Académica IESTP') ?></title>
    <!-- Google Fonts: Inter & Material Symbols Outlined (Design System Sección 3 y 4) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400,0,0" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'Roboto', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            primary: '#1D4ED8',   // blue-700
                            secondary: '#475569', // slate-600
                            success: '#059669',   // emerald-600
                            warning: '#D97706',   // amber-600
                            error: '#DC2626',     // red-600
                            bg: '#F8FAFC',        // slate-50
                            surface: '#FFFFFF',   // white
                            text: '#0F172A'       // slate-900
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F8FAFC;
            color: #0F172A;
            font-size: 14px;
            line-height: 1.5;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen flex flex-col">

    <!-- Barra Superior Institucional (Mockups 14.2 - 14.9) -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30 shadow-sm">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <!-- Identidad Institucional Izquierda -->
            <div class="flex items-center gap-4">
                <a href="<?= url('/dashboard') ?>" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-lg bg-blue-700 text-white flex items-center justify-center shadow-sm group-hover:bg-blue-800 transition">
                        <span class="material-symbols-outlined text-2xl">account_balance</span>
                    </div>
                    <div class="leading-tight">
                        <span class="block font-bold text-slate-900 text-sm tracking-tight">
                            <?= e($user['institucion_nombre'] ?? 'IESTP Todas las Artes') ?>
                        </span>
                        <span class="block text-xs text-slate-500">Plataforma Académica SOCI</span>
                    </div>
                </a>
                <span class="hidden md:inline-block h-6 w-px bg-slate-200 mx-2"></span>
                <span class="hidden md:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                    <span class="material-symbols-outlined text-sm">auto_awesome</span>
                    Copilotaje Curricular RAG (CNOF)
                </span>
            </div>

            <!-- Perfil de Usuario y Rol Derecha -->
            <div class="flex items-center gap-4">
                <div class="hidden sm:flex flex-col items-end">
                    <span class="text-sm font-semibold text-slate-900"><?= e($user['nombre'] ?? '') ?></span>
                    <span class="text-xs text-slate-500"><?= e($user['email'] ?? '') ?></span>
                </div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md text-xs font-semibold
                    <?php if (($user['rol'] ?? '') === 'Administrador'): ?>
                        bg-blue-700 text-white
                    <?php elseif (($user['rol'] ?? '') === 'Director'): ?>
                        bg-emerald-600 text-white
                    <?php else: ?>
                        bg-slate-700 text-white
                    <?php endif; ?>">
                    <span class="material-symbols-outlined text-base">verified_user</span>
                    <?= e($user['rol'] ?? 'Usuario') ?>
                </span>
                <a href="<?= url('/logout') ?>"
                   title="Cerrar Sesión"
                   class="min-h-[40px] px-3 rounded-md border border-slate-300 text-slate-700 hover:bg-red-50 hover:text-red-600 hover:border-red-200 flex items-center gap-1.5 text-xs font-medium transition">
                    <span class="material-symbols-outlined text-lg">logout</span>
                    <span class="hidden md:inline">Salir</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Contenedor Principal con Sidebar Lateral (Mockups 14.2 - 14.9) -->
    <div class="flex-1 max-w-[1440px] w-full mx-auto flex flex-col lg:flex-row">
        <!-- Sidebar de Navegación por Rol (RBAC) -->
        <aside class="w-full lg:w-64 bg-white border-b lg:border-b-0 lg:border-r border-slate-200 shrink-0 flex flex-col justify-between">
            <nav class="p-4 space-y-1">
                <div class="px-3 py-1.5 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Menú Principal
                </div>

                <a href="<?= url('/dashboard') ?>"
                   class="min-h-[40px] px-3 py-2 rounded-md flex items-center gap-3 text-sm font-medium transition <?= ($activeMenu ?? '') === 'dashboard' ? 'bg-blue-700 text-white shadow-sm' : 'text-slate-700 hover:bg-slate-100' ?>">
                    <span class="material-symbols-outlined text-xl">home</span>
                    <span>Dashboard</span>
                </a>

                <?php if (($user['rol'] ?? '') === 'Administrador'): ?>
                    <div class="pt-3 pb-1 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Seguridad y Gobernanza (Sprint 1)
                    </div>
                    <a href="<?= url('/admin/auditoria') ?>"
                       class="min-h-[40px] px-3 py-2 rounded-md flex items-center gap-3 text-sm font-medium transition <?= ($activeMenu ?? '') === 'auditoria' ? 'bg-blue-700 text-white shadow-sm' : 'text-slate-700 hover:bg-slate-100' ?>">
                        <span class="material-symbols-outlined text-xl">verified_user</span>
                        <span>Auditoría de Logs</span>
                    </a>
                    <a href="<?= url('/admin/backups') ?>"
                       class="min-h-[40px] px-3 py-2 rounded-md flex items-center gap-3 text-sm font-medium transition <?= ($activeMenu ?? '') === 'backups' ? 'bg-blue-700 text-white shadow-sm' : 'text-slate-700 hover:bg-slate-100' ?>">
                        <span class="material-symbols-outlined text-xl">backup</span>
                        <span>Copias de Seguridad</span>
                    </a>

                    <div class="pt-3 pb-1 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        SaaS B2B (Sprint 2)
                    </div>
                    <a href="<?= url('/admin/instituciones') ?>"
                       class="min-h-[40px] px-3 py-2 rounded-md flex items-center justify-between text-sm font-medium transition <?= ($activeMenu ?? '') === 'instituciones' ? 'bg-blue-700 text-white shadow-sm' : 'text-slate-700 hover:bg-slate-100' ?>">
                        <span class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-xl">domain</span>
                            <span>Instituciones B2B</span>
                        </span>
                        <span class="text-[10px] px-1.5 py-0.5 rounded <?= ($activeMenu ?? '') === 'instituciones' ? 'bg-blue-800 text-blue-100' : 'bg-slate-100 text-slate-500' ?>">HU-04</span>
                    </a>
                    <a href="<?= url('/admin/usuarios') ?>"
                       class="min-h-[40px] px-3 py-2 rounded-md flex items-center justify-between text-sm font-medium transition <?= ($activeMenu ?? '') === 'usuarios' ? 'bg-blue-700 text-white shadow-sm' : 'text-slate-700 hover:bg-slate-100' ?>">
                        <span class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-xl">group</span>
                            <span>Usuarios y CRUDs</span>
                        </span>
                        <span class="text-[10px] px-1.5 py-0.5 rounded <?= ($activeMenu ?? '') === 'usuarios' ? 'bg-blue-800 text-blue-100' : 'bg-slate-100 text-slate-500' ?>">HU-05</span>
                    </a>
                <?php endif; ?>

                <?php if (($user['rol'] ?? '') === 'Director' || ($user['rol'] ?? '') === 'Administrador'): ?>
                    <div class="pt-3 pb-1 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Gestión Curricular CNOF
                    </div>
                    <a href="<?= url('/director/cnof') ?>"
                       class="min-h-[40px] px-3 py-2 rounded-md flex items-center justify-between text-sm font-medium transition <?= ($activeMenu ?? '') === 'cnof' ? 'bg-blue-700 text-white shadow-sm' : 'text-slate-700 hover:bg-slate-100' ?>">
                        <span class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-xl">school</span>
                            <span>Carga de Programas</span>
                        </span>
                        <span class="text-[10px] px-1.5 py-0.5 rounded <?= ($activeMenu ?? '') === 'cnof' ? 'bg-blue-800 text-blue-100' : 'bg-slate-100 text-slate-500' ?>">HU-06</span>
                    </a>
                    <a href="<?= url('/director/asignacion') ?>"
                       class="min-h-[40px] px-3 py-2 rounded-md flex items-center justify-between text-sm font-medium transition <?= ($activeMenu ?? '') === 'asignacion' ? 'bg-blue-700 text-white shadow-sm' : 'text-slate-700 hover:bg-slate-100' ?>">
                        <span class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-xl">assignment_ind</span>
                            <span>Asignación Docente</span>
                        </span>
                        <span class="text-[10px] px-1.5 py-0.5 rounded <?= ($activeMenu ?? '') === 'asignacion' ? 'bg-blue-800 text-blue-100' : 'bg-slate-100 text-slate-500' ?>">HU-07</span>
                    </a>
                <?php endif; ?>

                <?php if (($user['rol'] ?? '') === 'Docente'): ?>
                    <div class="pt-3 pb-1 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Catálogo Oficial
                    </div>
                    <a href="<?= url('/director/cnof') ?>"
                       class="min-h-[40px] px-3 py-2 rounded-md flex items-center justify-between text-sm font-medium transition <?= ($activeMenu ?? '') === 'cnof' ? 'bg-blue-700 text-white shadow-sm' : 'text-slate-700 hover:bg-slate-100' ?>">
                        <span class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-xl">school</span>
                            <span>Catálogo CNOF (Lectura)</span>
                        </span>
                        <span class="text-[10px] px-1.5 py-0.5 rounded bg-slate-100 text-slate-500">HU-06</span>
                    </a>
                <?php endif; ?>

                <?php if (($user['rol'] ?? '') === 'Docente' || ($user['rol'] ?? '') === 'Administrador' || ($user['rol'] ?? '') === 'Director'): ?>
                    <div class="pt-3 pb-1 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Copilotaje Pedagógico IA
                    </div>
                    <a href="<?= url('/docente/silabo') ?>"
                       class="min-h-[40px] px-3 py-2 rounded-md flex items-center justify-between text-sm font-medium transition <?= ($activeMenu ?? '') === 'silabo' ? 'bg-blue-700 text-white shadow-sm' : 'text-slate-700 hover:bg-slate-100' ?>">
                        <span class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-xl">smart_toy</span>
                            <span>Sílabo Asistido IA</span>
                        </span>
                        <span class="text-[10px] px-1.5 py-0.5 rounded <?= ($activeMenu ?? '') === 'silabo' ? 'bg-blue-800 text-blue-100' : 'bg-slate-100 text-slate-500' ?>">HU-08</span>
                    </a>
                    <a href="<?= url('/docente/sesion') ?>"
                       class="min-h-[40px] px-3 py-2 rounded-md flex items-center justify-between text-sm font-medium transition <?= ($activeMenu ?? '') === 'sesion' ? 'bg-blue-700 text-white shadow-sm' : 'text-slate-700 hover:bg-slate-100' ?>">
                        <span class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-xl">auto_awesome</span>
                            <span>Sesiones de Aprendizaje</span>
                        </span>
                        <span class="text-[10px] px-1.5 py-0.5 rounded <?= ($activeMenu ?? '') === 'sesion' ? 'bg-blue-800 text-blue-100' : 'bg-slate-100 text-slate-500' ?>">HU-09</span>
                    </a>
                    <a href="<?= url('/docente/evaluacion') ?>"
                       class="min-h-[40px] px-3 py-2 rounded-md flex items-center justify-between text-sm font-medium transition <?= ($activeMenu ?? '') === 'evaluacion' ? 'bg-blue-700 text-white shadow-sm' : 'text-slate-700 hover:bg-slate-100' ?>">
                        <span class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-xl">rule</span>
                            <span>Instrumentos (20 pts)</span>
                        </span>
                        <span class="text-[10px] px-1.5 py-0.5 rounded <?= ($activeMenu ?? '') === 'evaluacion' ? 'bg-blue-800 text-blue-100' : 'bg-slate-100 text-slate-500' ?>">HU-10</span>
                    </a>
                    <a href="<?= url('/repositorio') ?>"
                       class="min-h-[40px] px-3 py-2 rounded-md flex items-center justify-between text-sm font-medium transition <?= ($activeMenu ?? '') === 'repositorio' ? 'bg-blue-700 text-white shadow-sm' : 'text-slate-700 hover:bg-slate-100' ?>">
                        <span class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-xl">folder_managed</span>
                            <span>Repositorio Histórico</span>
                        </span>
                        <span class="text-[10px] px-1.5 py-0.5 rounded <?= ($activeMenu ?? '') === 'repositorio' ? 'bg-blue-800 text-blue-100' : 'bg-slate-100 text-slate-500' ?>">HU-11</span>
                    </a>
                <?php endif; ?>

                <div class="pt-4 border-t border-slate-100 mt-4">
                    <a href="<?= url('/logout') ?>"
                       class="min-h-[40px] px-3 py-2 rounded-md flex items-center gap-3 text-sm font-medium text-slate-600 hover:bg-red-50 hover:text-red-600 transition">
                        <span class="material-symbols-outlined text-xl">logout</span>
                        <span>Cerrar Sesión</span>
                    </a>
                </div>
            </nav>

            <!-- Marca de Agua / Ilustración Institucional Inferior (Mockups 14.2 - 14.9) -->
            <div class="hidden lg:block p-4 m-4 rounded-xl bg-slate-50 border border-slate-200/80 text-center">
                <div class="w-12 h-12 mx-auto mb-2 rounded-full bg-blue-50 text-blue-700 flex items-center justify-center">
                    <span class="material-symbols-outlined text-2xl">gavel</span>
                </div>
                <p class="text-xs font-semibold text-slate-700">Cumplimiento Normativo</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Ley N.° 30512 y RVM N.° 049-2022-MINEDU (CNOF/LAG)</p>
            </div>
        </aside>

        <!-- Área de Contenido Principal -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 overflow-x-hidden">
            <?= $content ?>
        </main>
    </div>

    <!-- Snackbar / Toast Notification (Design System Sección 5.3: esquina inferior derecha, auto-cierre 4s) -->
    <?php if (!empty($flash)): ?>
        <div id="soci-snackbar"
             class="fixed bottom-5 right-5 z-50 max-w-md bg-slate-900 text-white px-4 py-3 rounded-lg shadow-xl border border-slate-700 flex items-center gap-3 transition-all duration-300">
            <?php if ($flash['type'] === 'success'): ?>
                <span class="material-symbols-outlined text-emerald-400 text-xl">check_circle</span>
            <?php elseif ($flash['type'] === 'warning'): ?>
                <span class="material-symbols-outlined text-amber-400 text-xl">warning</span>
            <?php else: ?>
                <span class="material-symbols-outlined text-red-400 text-xl">error</span>
            <?php endif; ?>
            <span class="text-sm font-medium"><?= e($flash['message']) ?></span>
            <button type="button" onclick="document.getElementById('soci-snackbar').remove()" class="text-slate-400 hover:text-white ml-2">
                <span class="material-symbols-outlined text-lg">close</span>
            </button>
        </div>
        <script>
            setTimeout(() => {
                const sb = document.getElementById('soci-snackbar');
                if (sb) {
                    sb.style.opacity = '0';
                    sb.style.transform = 'translateY(10px)';
                    setTimeout(() => sb.remove(), 300);
                }
            }, 4000);
        </script>
    <?php endif; ?>

</body>
</html>
