<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 Página no encontrada — SOCI</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400,0,0" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen flex items-center justify-center p-4 font-['Inter',sans-serif]">
    <div class="bg-white rounded-xl shadow-md border border-slate-200 max-w-md w-full p-8 text-center">
        <div class="w-14 h-14 mx-auto mb-4 rounded-full bg-red-50 text-red-600 flex items-center justify-center">
            <span class="material-symbols-outlined text-3xl">find_in_page</span>
        </div>
        <h1 class="text-2xl font-semibold text-slate-900">Ruta no encontrada (404)</h1>
        <p class="text-sm text-slate-600 mt-2">El recurso o módulo que intentas consultar no existe en la plataforma SOCI.</p>
        <a href="<?= url('/dashboard') ?>"
           class="mt-6 inline-flex items-center justify-center gap-2 min-h-[40px] px-5 rounded-md bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium shadow-sm transition">
            <span class="material-symbols-outlined text-lg">arrow_back</span>
            Volver al Inicio
        </a>
    </div>
</body>
</html>
