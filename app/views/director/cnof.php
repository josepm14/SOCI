<!-- Encabezado de Carga de Programas de Estudio CNOF (Fiel al Mockup 14.3 / UI-02 / HU-06) -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div class="flex items-start gap-3">
        <div class="w-11 h-11 rounded-full bg-slate-900 text-white flex items-center justify-center shrink-0 shadow-sm">
            <span class="material-symbols-outlined text-2xl">cloud_upload</span>
        </div>
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">
                <?= $isReadOnly ? 'Catálogo Curricular Oficial (CNOF — Modo Solo Lectura)' : 'Carga de Programas de Estudio' ?>
            </h1>
            <p class="text-sm text-slate-600">
                <?= $isReadOnly
                    ? 'Consulta las competencias, créditos, horas e indicadores oficiales cargados por Dirección Académica (HU-06 RN-01)'
                    : 'Sube los programas de estudio para alimentar la base de datos oficial del instituto (Contexto estricto RAG)' ?>
            </p>
        </div>
    </div>

    <?php if (!$isReadOnly): ?>
        <div class="flex flex-wrap items-center gap-2">
            <a href="<?= url('/director/cnof/template?format=csv') ?>"
               class="min-h-[40px] px-3 rounded-md border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 text-xs font-semibold flex items-center gap-1.5 transition">
                <span class="material-symbols-outlined text-base text-emerald-600">download</span>
                <span>Plantilla CSV</span>
            </a>
            <a href="<?= url('/director/cnof/template?format=json') ?>"
               class="min-h-[40px] px-3 rounded-md border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 text-xs font-semibold flex items-center gap-1.5 transition">
                <span class="material-symbols-outlined text-base text-blue-700">data_object</span>
                <span>Plantilla JSON</span>
            </a>
            <button type="button"
                    onclick="document.getElementById('manualCnofModal').classList.remove('hidden')"
                    class="min-h-[40px] px-4 rounded-md bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold shadow-sm flex items-center gap-1.5 transition">
                <span class="material-symbols-outlined text-base">add_circle</span>
                <span>+ Registro Individual (E3)</span>
            </button>
        </div>
    <?php endif; ?>
</div>

<!-- Banner Informativo Superior (Mockup 14.3) -->
<div class="mb-6 p-4 rounded-xl bg-blue-50/80 border border-blue-200 text-slate-800 flex items-start gap-3">
    <span class="material-symbols-outlined text-blue-700 text-2xl shrink-0 mt-0.5">info</span>
    <ul class="text-xs sm:text-sm space-y-1 list-disc list-inside text-slate-700">
        <li><strong>Formatos permitidos (UI-02):</strong> CSV (<code class="font-mono">.csv</code>) y JSON (<code class="font-mono">.json</code>) validados contra el esquema oficial del MINEDU.</li>
        <li><strong>Información a cargar:</strong> CNOF, Competencias, Indicadores de Logro, Contenidos y Bibliografía.</li>
        <li><strong>Regla RN-01:</strong> La información ingresada es <strong>inmutable para los docentes</strong> y actúa como fuente única de verdad del Guardrail IA.</li>
    </ul>
</div>

<!-- Alerta In-page de Error de Validación de Esquema (UI-02: "Estructura de archivo inválida.") -->
<?php if (!empty($uploadError)): ?>
    <div id="cnof-error-alert" role="alert" class="mb-6 p-4 rounded-md bg-red-50 border border-red-200 text-red-700 flex items-start gap-3 text-sm">
        <span class="material-symbols-outlined text-red-600 text-xl shrink-0">error</span>
        <div>
            <span class="font-semibold block">Validación de Esquema CNOF Fallida (UI-02)</span>
            <span><?= e($uploadError) ?></span>
        </div>
    </div>
<?php endif; ?>

<?php if (!$isReadOnly): ?>
    <!-- Zona Central de Carga Drag & Drop + Panel Lateral Checklist "Estructura del Archivo" (Mockup 14.3) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8">
        <!-- Zona Drag & Drop (8 columnas) -->
        <div class="lg:col-span-8 bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <form action="<?= url('/director/cnof/upload') ?>" method="POST" enctype="multipart/form-data" id="cnofUploadForm">
                <label for="archivo_cnof"
                       id="dropZone"
                       class="border-2 border-dashed border-slate-300 hover:border-blue-600 rounded-xl p-8 flex flex-col items-center justify-center text-center cursor-pointer bg-slate-50/60 hover:bg-blue-50/30 transition">
                    <div class="w-16 h-16 rounded-2xl bg-slate-800 text-white flex items-center justify-center shadow-md mb-4">
                        <span class="material-symbols-outlined text-4xl">upload_file</span>
                    </div>
                    <p class="text-base font-semibold text-slate-900">Arrastra tus archivos aquí</p>
                    <p class="text-xs text-slate-500 mt-1">o selecciona archivos estructurados desde tu equipo</p>

                    <input type="file"
                           name="archivo_cnof"
                           id="archivo_cnof"
                           accept=".csv,.json"
                           required
                           class="hidden"
                           onchange="handleFileSelect(this)">

                    <span class="mt-4 inline-flex items-center gap-2 min-h-[40px] px-5 rounded-md bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold shadow-sm transition">
                        <span class="material-symbols-outlined text-lg">folder_open</span>
                        <span>Seleccionar Archivos</span>
                    </span>

                    <p id="selectedFileName" class="mt-3 text-xs font-semibold text-emerald-700 hidden"></p>
                    <p class="mt-2 text-xs text-slate-400">Tamaño máximo por archivo: 10 MB (.csv, .json)</p>
                </label>

                <div class="mt-4 flex justify-end">
                    <button type="submit"
                            class="min-h-[40px] px-5 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm flex items-center gap-2 transition">
                        <span class="material-symbols-outlined text-lg">gavel</span>
                        <span>Validar Esquema e Importar CNOF</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Panel Lateral Checklist: Estructura del Archivo (Mockup 14.3) -->
        <div class="lg:col-span-4 bg-white rounded-xl border border-slate-200 shadow-sm p-6 flex flex-col justify-between">
            <div>
                <h2 class="text-base font-semibold text-slate-900 flex items-center gap-2 pb-3 border-b border-slate-200">
                    <span class="material-symbols-outlined text-emerald-600">fact_check</span>
                    Estructura del Archivo
                </h2>
                <ul class="mt-4 space-y-3 text-sm text-slate-700">
                    <li class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-emerald-600 text-xl">check_circle</span>
                        <span><strong>CNOF</strong> (<code class="text-xs font-mono bg-slate-100 px-1 rounded">codigo_cnof</code>, <code class="text-xs font-mono bg-slate-100 px-1 rounded">nombre_programa</code>)</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-emerald-600 text-xl">check_circle</span>
                        <span><strong>Competencias</strong> (<code class="text-xs font-mono bg-slate-100 px-1 rounded">unidad_competencia</code>, <code class="text-xs font-mono bg-slate-100 px-1 rounded">capacidad</code>)</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-emerald-600 text-xl">check_circle</span>
                        <span><strong>Indicadores</strong> (<code class="text-xs font-mono bg-slate-100 px-1 rounded">codigo_indicador</code>, <code class="text-xs font-mono bg-slate-100 px-1 rounded">indicador_logro</code>)</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-emerald-600 text-xl">check_circle</span>
                        <span><strong>Contenidos</strong> (<code class="text-xs font-mono bg-slate-100 px-1 rounded">contenidos</code>, <code class="text-xs font-mono bg-slate-100 px-1 rounded">creditos</code>, <code class="text-xs font-mono bg-slate-100 px-1 rounded">horas</code>)</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-emerald-600 text-xl">check_circle</span>
                        <span><strong>Bibliografía</strong> (<code class="text-xs font-mono bg-slate-100 px-1 rounded">bibliografia</code>)</span>
                    </li>
                </ul>
            </div>

            <div class="mt-6 p-3 rounded-lg bg-slate-50 border border-slate-200 text-xs text-slate-600">
                <span class="font-semibold text-slate-800 block mb-0.5">Guardrail Determinista:</span>
                Todo indicador importado se indexa en <code class="font-mono">Indicadores_Logro</code> para impedir alucinaciones del LLM.
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Catálogo Oficial CNOF Cargado en Base de Datos (Modo Inmutable para Docentes - HU-06 E4 / RN-01) -->
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-lg font-semibold text-slate-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-blue-700">school</span>
                Unidades Didácticas e Indicadores Oficiales CNOF en Base de Datos
            </h2>
            <p class="text-xs text-slate-500">Datos normativos de solo lectura que se inyectan como contexto estricto en el motor RAG</p>
        </div>

        <form action="<?= url('/director/cnof') ?>" method="GET" class="flex items-center gap-2">
            <select name="programa_id" onchange="this.form.submit()"
                    class="min-h-[38px] px-3 py-1.5 rounded-md border border-slate-300 bg-white text-xs font-medium text-slate-800">
                <option value="0">Todos los Programas de Estudio</option>
                <?php foreach ($programas as $p): ?>
                    <option value="<?= (int)$p['id'] ?>" <?= $programaFiltro === (int)$p['id'] ? 'selected' : '' ?>>
                        <?= e($p['nombre_programa']) ?> (<?= e($p['codigo_cnof']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-100 border-b border-slate-200 text-xs font-semibold text-slate-700 uppercase tracking-wider">
                    <th class="py-3 px-4">Programa / Código CNOF</th>
                    <th class="py-3 px-4">Unidad Didáctica</th>
                    <th class="py-3 px-4">Créditos / Horas</th>
                    <th class="py-3 px-4">Unidad de Competencia (Inmutable)</th>
                    <th class="py-3 px-4">Indicadores de Logro Oficiales</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-sm">
                <?php foreach ($unidades as $ud): ?>
                    <tr class="even:bg-slate-50 hover:bg-blue-50 transition align-top">
                        <td class="py-3.5 px-4">
                            <span class="font-semibold text-slate-900 block"><?= e($ud['nombre_programa']) ?></span>
                            <span class="font-mono text-xs text-blue-700 bg-blue-50 px-2 py-0.5 rounded border border-blue-200 inline-block mt-1">
                                <?= e($ud['codigo_cnof']) ?>
                            </span>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="font-semibold text-slate-900 block"><?= e($ud['nombre']) ?></span>
                            <span class="text-xs text-slate-500">Ciclo <?= e($ud['periodo_academico']) ?></span>
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap text-xs text-slate-700">
                            <span class="font-bold text-slate-900"><?= (int)$ud['creditos'] ?> Créditos</span><br>
                            <span>Total: <?= (int)$ud['horas'] ?> hrs (T: <?= (int)$ud['horas_teoricas'] ?>h / P: <?= (int)$ud['horas_practicas'] ?>h)</span>
                        </td>
                        <td class="py-3.5 px-4 text-xs text-slate-700 max-w-xs">
                            <?= e($ud['unidad_competencia']) ?>
                        </td>
                        <td class="py-3.5 px-4 text-xs">
                            <ul class="space-y-1.5">
                                <?php foreach ($ud['indicadores'] as $ind): ?>
                                    <li class="p-2 rounded bg-slate-50 border border-slate-200">
                                        <span class="font-mono font-bold text-blue-700"><?= e($ind['codigo_indicador']) ?>:</span>
                                        <span class="text-slate-800"><?= e($ind['descripcion']) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Tabla Inferior: Historial de Cargas (Mockup 14.3 + Design System 5.5) -->
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
        <h2 class="text-lg font-semibold text-slate-800 flex items-center gap-2">
            <span class="material-symbols-outlined text-slate-700">history</span>
            Historial de Cargas
        </h2>
        <a href="<?= url('/director/cnof') ?>"
           class="min-h-[36px] px-3 rounded-md border border-slate-300 text-slate-700 hover:bg-slate-100 text-xs font-semibold flex items-center gap-1.5 transition">
            <span class="material-symbols-outlined text-base">refresh</span>
            <span>Actualizar</span>
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-100 border-b border-slate-200 text-xs font-semibold text-slate-700 uppercase tracking-wider">
                    <th class="py-3.5 px-4">N°</th>
                    <th class="py-3.5 px-4">Fecha y Hora</th>
                    <th class="py-3.5 px-4">Archivo</th>
                    <th class="py-3.5 px-4">Estado</th>
                    <th class="py-3.5 px-4">Observaciones</th>
                    <th class="py-3.5 px-4 text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-sm">
                <?php foreach ($historial as $h): ?>
                    <tr class="even:bg-slate-50 hover:bg-blue-50 transition">
                        <td class="py-3 px-4 font-semibold text-slate-900"><?= (int)$h['id'] ?></td>
                        <td class="py-3 px-4 text-slate-700"><?= e(date('d/m/Y h:i A', strtotime($h['fecha_carga']))) ?></td>
                        <td class="py-3 px-4 font-mono text-xs font-semibold text-slate-800"><?= e($h['nombre_archivo']) ?></td>
                        <td class="py-3 px-4">
                            <?php if ($h['estado'] === 'Completado'): ?>
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-600 border border-emerald-200">
                                    <span class="material-symbols-outlined text-sm">check_circle</span> Completado
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-50 text-red-600 border border-red-200">
                                    <span class="material-symbols-outlined text-sm">error</span> Fallido
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="py-3 px-4 text-slate-600"><?= e($h['observaciones']) ?></td>
                        <td class="py-3 px-4 text-center">
                            <a href="<?= url('/director/cnof/template?format=csv') ?>"
                               title="Descargar esquema de referencia"
                               class="inline-flex items-center justify-center w-8 h-8 rounded-md border border-slate-300 bg-white text-slate-700 hover:bg-blue-50 hover:text-blue-700 transition">
                                <span class="material-symbols-outlined text-lg">download</span>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (!$isReadOnly): ?>
    <!-- Modal MD3: Registro Individual mediante Formulario Estructurado (HU-06 Escenario 3) -->
    <div id="manualCnofModal" class="hidden fixed inset-0 z-50 backdrop-blur-sm bg-slate-900/50 flex items-center justify-center p-4 overflow-y-auto">
        <div class="bg-white rounded-xl shadow-2xl border border-slate-200 max-w-2xl w-full overflow-hidden my-8">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-slate-800 flex items-center gap-2">
                    <span class="material-symbols-outlined text-blue-700">school</span>
                    Registro Estructurado de Programa / Unidad Didáctica CNOF
                </h3>
                <button type="button" onclick="document.getElementById('manualCnofModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-700">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <form action="<?= url('/director/cnof/save-manual') ?>" method="POST">
                <div class="p-6 space-y-4 text-sm max-h-[75vh] overflow-y-auto">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Código CNOF *</label>
                            <input type="text" name="codigo_cnof" required placeholder="CNOF-I2601-3-001"
                                   class="w-full min-h-[40px] px-3 py-2 rounded-md border border-slate-300 font-mono">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Nombre del Programa de Estudios *</label>
                            <input type="text" name="nombre_programa" required placeholder="Ej. Gastronomía"
                                   class="w-full min-h-[40px] px-3 py-2 rounded-md border border-slate-300">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Unidad Didáctica *</label>
                            <input type="text" name="unidad_didactica" required placeholder="Ej. Pastelería Fina"
                                   class="w-full min-h-[40px] px-3 py-2 rounded-md border border-slate-300">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Créditos *</label>
                            <input type="number" name="creditos" required min="1" max="12" value="4"
                                   class="w-full min-h-[40px] px-3 py-2 rounded-md border border-slate-300">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Total Horas *</label>
                            <input type="number" name="horas" required min="16" max="300" value="90"
                                   class="w-full min-h-[40px] px-3 py-2 rounded-md border border-slate-300">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Horas Teóricas *</label>
                            <input type="number" name="horas_teoricas" required min="0" value="36"
                                   class="w-full min-h-[40px] px-3 py-2 rounded-md border border-slate-300">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Horas Prácticas *</label>
                            <input type="number" name="horas_practicas" required min="0" value="54"
                                   class="w-full min-h-[40px] px-3 py-2 rounded-md border border-slate-300">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Unidad de Competencia (CNOF) *</label>
                        <textarea name="unidad_competencia" rows="2" required placeholder="UC1: Elaborar productos de pastelería..."
                                  class="w-full p-3 rounded-md border border-slate-300"></textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Cód. Indicador *</label>
                            <input type="text" name="codigo_indicador" required value="IL-01"
                                   class="w-full min-h-[40px] px-3 py-2 rounded-md border border-slate-300 font-mono">
                        </div>
                        <div class="sm:col-span-3">
                            <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Indicador de Logro Oficial *</label>
                            <input type="text" name="indicador_logro" required placeholder="Ejecuta procesos de horneado y decoración..."
                                   class="w-full min-h-[40px] px-3 py-2 rounded-md border border-slate-300">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Contenidos (separados por |) *</label>
                        <input type="text" name="contenidos" required placeholder="Masas quebradas | Cremas base | Decoración"
                               class="w-full min-h-[40px] px-3 py-2 rounded-md border border-slate-300">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Bibliografía Oficial (separada por |)</label>
                        <input type="text" name="bibliografia" placeholder="MINEDU (2022). CNOF Gastronomía."
                               class="w-full min-h-[40px] px-3 py-2 rounded-md border border-slate-300">
                    </div>
                </div>

                <div class="px-6 py-3 bg-slate-50 border-t border-slate-200 flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('manualCnofModal').classList.add('hidden')"
                            class="min-h-[40px] px-4 rounded-md border border-slate-300 text-slate-700 hover:bg-slate-100 text-sm font-medium">
                        Cancelar
                    </button>
                    <button type="submit"
                            class="min-h-[40px] px-4 rounded-md bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold shadow-sm">
                        Guardar en Catálogo CNOF
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function handleFileSelect(input) {
            const label = document.getElementById('selectedFileName');
            if (input.files && input.files.length > 0) {
                label.textContent = 'Archivo seleccionado: ' + input.files[0].name;
                label.classList.remove('hidden');
            }
        }
    </script>
<?php endif; ?>
