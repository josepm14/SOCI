<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Iniciar Sesión — SOCI') ?></title>
    <!-- Google Fonts: Inter & Material Symbols Outlined (Design System Sección 3 y 4) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400,0,0" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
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
<body class="bg-slate-100 text-slate-900 min-h-screen flex flex-col items-center justify-center p-4 sm:p-6">

    <!-- Tarjeta Principal de Autenticación en 2 Paneles (Fiel al Mockup 14.1: Interfaz de Autenticación) -->
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 max-w-4xl w-full overflow-hidden grid grid-cols-1 md:grid-cols-12">

        <!-- Panel Izquierdo Institucional: IESTP TODAS LAS ARTES (Mockup 14.1) -->
        <div class="md:col-span-5 bg-slate-50 border-b md:border-b-0 md:border-r border-slate-200 p-8 flex flex-col items-center justify-between text-center relative overflow-hidden">
            <div class="w-full flex flex-col items-center mt-2">
                <!-- Isotipo Institucional Templo / Columnas Clásicas -->
                <div class="w-20 h-20 rounded-2xl bg-blue-700 text-white flex items-center justify-center shadow-md mb-4">
                    <span class="material-symbols-outlined text-5xl">account_balance</span>
                </div>
                <h2 class="text-xl font-bold tracking-tight text-slate-900 uppercase">IESTP</h2>
                <h3 class="text-lg font-bold tracking-wide text-slate-800 uppercase border-b-2 border-slate-300 pb-2 px-4">
                    TODAS LAS ARTES
                </h3>
                <p class="mt-3 text-sm italic text-slate-600 max-w-[220px]">
                    “Formación, creatividad y talento para el futuro”
                </p>
            </div>

            <!-- Composición Visual Artística Institucional (Paleta, Libro y Música como en Mockup 14.1) -->
            <div class="my-6 flex items-center justify-center gap-4 text-slate-500">
                <div class="w-14 h-14 rounded-full bg-white border border-slate-200 shadow-sm flex items-center justify-center text-blue-700">
                    <span class="material-symbols-outlined text-3xl">palette</span>
                </div>
                <div class="w-16 h-16 rounded-full bg-blue-700 text-white shadow-md flex items-center justify-center">
                    <span class="material-symbols-outlined text-3xl">menu_book</span>
                </div>
                <div class="w-14 h-14 rounded-full bg-white border border-slate-200 shadow-sm flex items-center justify-center text-blue-700">
                    <span class="material-symbols-outlined text-3xl">music_note</span>
                </div>
            </div>

            <div class="w-full pt-4 border-t border-slate-200/80 text-xs text-slate-500">
                <span class="font-semibold text-slate-700 block">Sistema SOCI v1.0</span>
                Orquestación Curricular Inteligente alineada al CNOF / MINEDU
            </div>
        </div>

        <!-- Panel Derecho: Formulario de Inicio de Sesión (Mockup 14.1 + Design System) -->
        <div class="md:col-span-7 p-8 sm:p-10 flex flex-col justify-center bg-white">
            <div class="mb-6 text-center md:text-left">
                <h1 class="text-2xl font-semibold text-slate-900">Iniciar Sesión</h1>
                <p class="text-sm text-slate-600 mt-1">Accede a tu cuenta institucional para continuar</p>
            </div>

            <!-- Alerta In-page de Error (Design System Sección 5.3: bg-red-50 text-red-700 border-red-200) -->
            <?php if (!empty($error)): ?>
                <div id="login-error-alert" role="alert" class="mb-5 p-3.5 rounded-md bg-red-50 border border-red-200 text-red-700 flex items-start gap-2.5 text-sm">
                    <span class="material-symbols-outlined text-red-600 text-xl shrink-0">error</span>
                    <div class="flex-1">
                        <span class="font-semibold block">Error de Autenticación</span>
                        <span><?= e($error) ?></span>
                    </div>
                </div>
            <?php endif; ?>

            <form action="<?= url('/login') ?>" method="POST" id="loginForm" class="space-y-4" novalidate>
                <!-- Campo Correo Electrónico (UI-01: email) -->
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Correo electrónico institucional
                    </label>
                    <div class="relative">
                        <span class="material-symbols-outlined text-slate-400 text-xl absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">
                            mail
                        </span>
                        <input type="email"
                               id="email"
                               name="email"
                               value="<?= e($oldEmail ?? '') ?>"
                               placeholder="usuario@iestp.edu.pe"
                               required
                               autocomplete="username"
                               class="w-full min-h-[42px] pl-11 pr-4 py-2 rounded-md border border-slate-300 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-blue-700 focus:border-blue-700 transition">
                    </div>
                    <p id="emailClientError" class="hidden mt-1.5 text-xs text-red-600 font-medium flex items-center gap-1">
                        <span class="material-symbols-outlined text-sm">warning</span>
                        <span>Correo no autorizado. Debe pertenecer al dominio institucional (ej. @iestptodaslasartes.edu.pe o @iestp.edu.pe).</span>
                    </p>
                </div>

                <!-- Campo Contraseña con botón Mostrar/Ocultar (UI-01: password) -->
                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Contraseña
                    </label>
                    <div class="relative">
                        <span class="material-symbols-outlined text-slate-400 text-xl absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">
                            lock
                        </span>
                        <input type="password"
                               id="password"
                               name="password"
                               placeholder="Mínimo 8 caracteres"
                               required
                               minlength="8"
                               autocomplete="current-password"
                               class="w-full min-h-[42px] pl-11 pr-11 py-2 rounded-md border border-slate-300 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-blue-700 focus:border-blue-700 transition">
                        <button type="button"
                                onclick="togglePasswordVisibility()"
                                title="Mostrar / Ocultar contraseña"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 focus:outline-none">
                            <span id="eyeIcon" class="material-symbols-outlined text-xl">visibility_off</span>
                        </button>
                    </div>
                </div>

                <!-- Recordar sesión y ¿Olvidaste tu contraseña? (Mockup 14.1) -->
                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-700 focus:ring-blue-700">
                        <span>Recordar sesión</span>
                    </label>
                    <button type="button"
                            onclick="document.getElementById('recoverModal').classList.remove('hidden')"
                            class="text-blue-600 hover:underline font-medium">
                        ¿Olvidaste tu contraseña?
                    </button>
                </div>

                <!-- Primary Button (Design System 5.1: bg-blue-700 hover:bg-blue-800 min-h-[40px] rounded-md shadow-sm) -->
                <button type="submit"
                        class="w-full min-h-[42px] px-4 py-2.5 rounded-md bg-blue-700 hover:bg-blue-800 text-white font-semibold text-sm shadow-sm flex items-center justify-center gap-2 transition">
                    <span class="material-symbols-outlined text-xl">login</span>
                    <span>Iniciar Sesión</span>
                </button>
            </form>

            <!-- Pie de Seguridad del Formulario (Mockup 14.1) -->
            <div class="mt-6 pt-4 border-t border-slate-200 text-center">
                <div class="flex items-center justify-center gap-2 text-xs text-slate-500">
                    <span class="font-medium text-slate-700">IESTP Todas las Artes</span>
                </div>
                <div class="mt-1.5 flex items-center justify-center gap-1.5 text-xs text-slate-500">
                    <span class="material-symbols-outlined text-sm text-emerald-600">verified_user</span>
                    <span>Tu información está segura con nosotros (Cifrado Bcrypt & RBAC)</span>
                </div>
            </div>

            <!-- Panel de Acceso Rápido para Pruebas de Escenarios BDD (HU-01) -->
            <div class="mt-5 p-3 rounded-lg bg-slate-50 border border-slate-200">
                <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-2 flex items-center gap-1">
                    <span class="material-symbols-outlined text-sm text-blue-700">science</span>
                    Credenciales Semilla para Pruebas (Clic para autocompletar):
                </p>
                <div class="flex flex-wrap gap-1.5">
                    <button type="button" onclick="fillDemo('admin@iestp.edu.pe', '12345678')"
                            class="text-xs px-2.5 py-1 rounded bg-blue-50 text-blue-700 hover:bg-blue-100 border border-blue-200 font-medium transition">
                        Administrador
                    </button>
                    <button type="button" onclick="fillDemo('director@iestp.edu.pe', '12345678')"
                            class="text-xs px-2.5 py-1 rounded bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 font-medium transition">
                        Director
                    </button>
                    <button type="button" onclick="fillDemo('ana.perez@iestp.edu.pe', '12345678')"
                            class="text-xs px-2.5 py-1 rounded bg-slate-100 text-slate-700 hover:bg-slate-200 border border-slate-300 font-medium transition">
                        Docente (Ana)
                    </button>
                    <button type="button" onclick="fillDemo('maria.lopez@iestp.edu.pe', '12345678')"
                            class="text-xs px-2.5 py-1 rounded bg-amber-50 text-amber-700 hover:bg-amber-100 border border-amber-200 font-medium transition">
                        Inactivo (E3)
                    </button>
                    <button type="button" onclick="fillDemo('externo@gmail.com', '12345678')"
                            class="text-xs px-2.5 py-1 rounded bg-red-50 text-red-700 hover:bg-red-100 border border-red-200 font-medium transition">
                        No autorizado (E2)
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal MD3: Recuperación de Contraseña (Design System 5.2: backdrop-blur-sm bg-slate-900/50) -->
    <div id="recoverModal" class="hidden fixed inset-0 z-50 backdrop-blur-sm bg-slate-900/50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl border border-slate-200 max-w-md w-full overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-slate-800 flex items-center gap-2">
                    <span class="material-symbols-outlined text-blue-700">lock_reset</span>
                    Recuperación de Credenciales
                </h3>
                <button type="button" onclick="document.getElementById('recoverModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-700">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <div class="p-6 text-sm text-slate-700 space-y-3">
                <p>Por políticas de seguridad institucional (<strong>RBAC / ISO 25010</strong>), el restablecimiento de contraseñas se gestiona a través de la Dirección Académica o el Administrador del IESTP.</p>
                <div class="p-3 rounded-md bg-blue-50 border border-blue-200 text-blue-800 text-xs">
                    Contacta a soporte técnico institucional: <strong>admin@iestp.edu.pe</strong> indicando tu código docente o DNI.
                </div>
            </div>
            <div class="px-6 py-3 bg-slate-50 border-t border-slate-200 flex justify-end gap-2">
                <button type="button"
                        onclick="document.getElementById('recoverModal').classList.add('hidden')"
                        class="min-h-[40px] px-4 rounded-md bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium shadow-sm transition">
                    Entendido
                </button>
            </div>
        </div>
    </div>

    <script>
        function togglePasswordVisibility() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.textContent = 'visibility';
            } else {
                input.type = 'password';
                icon.textContent = 'visibility_off';
            }
        }

        function fillDemo(email, pass) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = pass;
            document.getElementById('emailClientError').classList.add('hidden');
        }
    </script>
</body>
</html>
