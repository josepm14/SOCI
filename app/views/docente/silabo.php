<!-- Encabezado Institucional (Mockups 14.5 y 14.6: Módulo Asistente de Creación de Sílabos - HU-08) -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
            <a href="<?= url('/dashboard') ?>" class="hover:text-blue-600">Inicio</a>
            <span>/</span>
            <span>Copilotaje Pedagógico IA</span>
            <span>/</span>
            <span class="text-slate-800 font-medium">Sílabo Institucional (HU-08)</span>
        </div>
        <h1 class="text-2xl font-semibold text-slate-900 flex items-center gap-2.5">
            <span class="material-symbols-outlined text-blue-700 text-3xl">smart_toy</span>
            Asistente de Creación de Sílabos con IA (CNOF/LAG)
        </h1>
        <p class="text-sm text-slate-600 mt-0.5">
            Generación mediante RAG estricto, validación de horas/créditos y filtro antialucinación contra el Catálogo Nacional.
        </p>
    </div>

    <?php if (!empty($currentDoc)): ?>
        <div class="flex flex-wrap items-center gap-2">
            <a href="<?= url('/docente/silabo/export?doc_id=' . (int)$currentDoc['id'] . '&format=pdf') ?>"
               target="_blank"
               class="min-h-[40px] px-3.5 rounded-md bg-white border border-slate-300 text-slate-700 hover:bg-slate-100 text-xs font-semibold flex items-center gap-1.5 transition">
                <span class="material-symbols-outlined text-base text-red-600">picture_as_pdf</span>
                Exportar PDF
            </a>
            <a href="<?= url('/docente/silabo/export?doc_id=' . (int)$currentDoc['id'] . '&format=word') ?>"
               class="min-h-[40px] px-3.5 rounded-md bg-white border border-slate-300 text-slate-700 hover:bg-slate-100 text-xs font-semibold flex items-center gap-1.5 transition">
                <span class="material-symbols-outlined text-base text-blue-700">description</span>
                Exportar Word
            </a>
            <?php if ($currentDoc['estado'] === 'Aprobado'): ?>
                <a href="<?= url('/docente/sesion?du_id=' . (int)$selectedDuId) ?>"
                   class="min-h-[40px] px-4 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm flex items-center gap-1.5 transition">
                    <span class="material-symbols-outlined text-base">auto_awesome</span>
                    Ir a Sesiones (HU-09)
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Barra Superior de Selección en 3 Clics (Ley de Hick — Design System Sección 2 y Mockup 14.5) -->
<div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 mb-6">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
        <!-- Selector 1: Programa de Estudios (Solo lectura derivada de la unidad asignada) -->
        <div class="md:col-span-3">
            <label class="block text-sm font-medium text-slate-700 mb-1">1. Programa de Estudios</label>
            <input type="text"
                   readonly
                   value="<?= e($unitContext['nombre_programa'] ?? 'Sin asignación') ?> (<?= e($unitContext['codigo_cnof'] ?? '') ?>)"
                   class="w-full h-10 px-3 py-2 rounded-md border border-slate-200 bg-slate-100 text-slate-600 text-sm cursor-not-allowed">
        </div>

        <!-- Selector 2: Unidad Didáctica Asignada (HU-08 RN-03) -->
        <div class="md:col-span-4">
            <label for="select_du_id" class="block text-sm font-medium text-slate-700 mb-1">2. Unidad Didáctica Asignada (RN-03)</label>
            <select id="select_du_id"
                    onchange="window.location.href='<?= url('/docente/silabo?du_id=') ?>' + this.value"
                    class="w-full h-10 px-3 py-2 rounded-md border border-slate-300 bg-white text-slate-900 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                <?php foreach ($assignedUnits as $u): ?>
                    <option value="<?= (int)$u['docente_unidad_id'] ?>" <?= (int)$u['docente_unidad_id'] === (int)$selectedDuId ? 'selected' : '' ?>>
                        <?= e($u['unidad_nombre']) ?> — <?= e($u['nombre_programa']) ?> (<?= (int)$u['creditos'] ?> crd. / <?= (int)$u['horas'] ?> hrs.)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Selector 3: Periodo Académico -->
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1">3. Periodo / Semestre</label>
            <input type="text"
                   readonly
                   value="Ciclo <?= e($unitContext['periodo_academico'] ?? 'II') ?> (<?= e($unitContext['semestre'] ?? '2025-II') ?>)"
                   class="w-full h-10 px-3 py-2 rounded-md border border-slate-200 bg-slate-100 text-slate-600 text-sm cursor-not-allowed">
        </div>

        <!-- Botón Principal: Generar Sílabo con IA (Mockup 14.5 / 14.6) -->
        <div class="md:col-span-3">
            <form method="POST" action="<?= url('/docente/silabo/generate') ?>" id="form-generate-silabo" onsubmit="activarSkeletonSilabo()">
                <input type="hidden" name="docente_unidad_id" value="<?= (int)$selectedDuId ?>">
                <div class="flex flex-col gap-1.5">
                    <button type="submit"
                            id="btn-generate-silabo"
                            <?= empty($unitContext) ? 'disabled' : '' ?>
                            class="w-full min-h-[40px] px-4 py-2 rounded-md bg-blue-700 hover:bg-blue-800 text-white font-medium text-sm shadow-sm flex items-center justify-center gap-2 transition disabled:opacity-50 disabled:cursor-not-allowed">
                        <span class="material-symbols-outlined text-lg">auto_awesome</span>
                        <span>Generar Sílabo</span>
                    </button>
                    <label class="inline-flex items-center gap-1.5 text-[11px] text-slate-500 cursor-pointer select-none">
                        <input type="checkbox" name="simulate_hallucination" value="1" class="rounded border-slate-300 text-blue-700 focus:ring-blue-500">
                        <span>Simular intento de alucinación (Probar Escenario 3 Guardrail)</span>
                    </label>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Skeleton Loader + Barra de Progreso (Visibilidad del Estado del Sistema de Nielsen — Design System Sección 2 y 5.3) -->
<div id="silabo-skeleton-loader" class="hidden bg-white rounded-xl border border-blue-200 shadow-sm p-6 mb-6">
    <div class="flex items-center justify-between mb-3">
        <div class="flex items-center gap-2.5">
            <span class="material-symbols-outlined text-blue-700 animate-spin">autorenew</span>
            <span class="text-sm font-semibold text-slate-800" id="skeleton-status-text">
                Extrayendo contexto oficial CNOF desde MySQL y estructurando 16 semanas lectivas + 2 EFSRT...
            </span>
        </div>
        <span class="text-xs font-mono text-blue-700 font-semibold">SLA Máx: 15.0 s (RN-02)</span>
    </div>
    <!-- Barra de progreso lineal -->
    <div class="w-full bg-slate-100 rounded-full h-2.5 mb-6 overflow-hidden">
        <div id="skeleton-progress-bar" class="bg-blue-700 h-2.5 rounded-full transition-all duration-300" style="width: 25%"></div>
    </div>
    <!-- Bloques Skeleton (animate-pulse imitando los bloques del documento) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 animate-pulse">
        <div class="space-y-4">
            <div class="h-6 bg-slate-200 rounded w-1/3"></div>
            <div class="h-20 bg-slate-100 rounded-lg border border-slate-200"></div>
            <div class="h-6 bg-slate-200 rounded w-1/2"></div>
            <div class="h-32 bg-slate-100 rounded-lg border border-slate-200"></div>
        </div>
        <div class="space-y-4">
            <div class="h-6 bg-slate-200 rounded w-2/5"></div>
            <div class="h-48 bg-slate-100 rounded-lg border border-slate-200"></div>
            <div class="h-10 bg-slate-200 rounded w-full"></div>
        </div>
    </div>
</div>

<?php if (!empty($unitContext) && !empty($currentDoc)): ?>
    <!-- Banner de Validación Guardrail IA (UI-03) -->
    <?php if (!empty($validation) && !$validation['valid']): ?>
        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 flex items-start gap-3">
            <span class="material-symbols-outlined text-red-600 text-xl mt-0.5">gpp_bad</span>
            <div class="text-sm">
                <p class="font-semibold">Bloqueo Preventivo del Guardrail IA (Poka-Yoke Activo):</p>
                <ul class="list-disc list-inside text-xs mt-1 space-y-0.5">
                    <?php foreach ($validation['errors'] as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    <?php endif; ?>

    <!-- Workspace Principal en 2 Columnas (Mockups 14.5 y 14.6: Vista Previa del Sílabo + Edición Manual) -->
    <div id="silabo-workspace-content" class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8">

        <!-- COLUMNA IZQUIERDA (7 cols): Vista Previa del Sílabo Institucional -->
        <div class="lg:col-span-7 bg-white rounded-xl border border-slate-200 shadow-sm flex flex-col overflow-hidden">
            <!-- Cabecera del Panel Izquierdo con Badge de Latencia IA -->
            <div class="px-6 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2 bg-slate-50/60">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-blue-700">visibility</span>
                    <h2 class="text-lg font-semibold text-slate-800">Vista Previa del Sílabo</h2>
                    <span class="text-xs font-mono px-2 py-0.5 rounded bg-slate-200 text-slate-700 font-semibold">
                        <?= e($currentDoc['codigo_documento']) ?> (<?= e($currentDoc['version']) ?>)
                    </span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <span class="material-symbols-outlined text-sm">bolt</span>
                        Generación Exitosa (<?= number_format((float)($currentDoc['latencia_ia_segundos'] ?? 9.4), 1) ?> s)
                    </span>
                    <?php if ($currentDoc['estado'] === 'Aprobado'): ?>
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-600 text-white">
                            <span class="material-symbols-outlined text-sm">verified</span> Aprobado
                        </span>
                    <?php else: ?>
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                            <span class="material-symbols-outlined text-sm">edit_document</span> Borrador
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Pestañas de Navegación Interna (Mockup 14.5: Resumen | Programación | Evaluación | Anexos) -->
            <div class="px-6 border-b border-slate-200 bg-white flex gap-1 overflow-x-auto">
                <button type="button" onclick="switchSilaboTab('resumen')" id="tab-btn-resumen"
                        class="silabo-tab-btn px-4 py-3 text-xs font-semibold border-b-2 border-blue-700 text-blue-700 flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-base">summarize</span>
                    Resumen
                </button>
                <button type="button" onclick="switchSilaboTab('programacion')" id="tab-btn-programacion"
                        class="silabo-tab-btn px-4 py-3 text-xs font-semibold border-b-2 border-transparent text-slate-600 hover:text-slate-900 flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-base">calendar_month</span>
                    Programación (18 Semanas)
                </button>
                <button type="button" onclick="switchSilaboTab('evaluacion')" id="tab-btn-evaluacion"
                        class="silabo-tab-btn px-4 py-3 text-xs font-semibold border-b-2 border-transparent text-slate-600 hover:text-slate-900 flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-base">grading</span>
                    Evaluación (EP, ET, EF, PC)
                </button>
                <button type="button" onclick="switchSilaboTab('anexos')" id="tab-btn-anexos"
                        class="silabo-tab-btn px-4 py-3 text-xs font-semibold border-b-2 border-transparent text-slate-600 hover:text-slate-900 flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-base">menu_book</span>
                    Anexos y Guardrail
                </button>
            </div>

            <!-- Contenido de Pestaña 1: RESUMEN (Datos CNOF Inmutables + Sumilla + Capacidad + Competencias Transversales) -->
            <div id="tab-panel-resumen" class="silabo-tab-panel p-6 space-y-5">
                <!-- Bloque de Datos Oficiales CNOF Inmutables (HU-08 RN-01) -->
                <div class="p-4 rounded-lg bg-slate-50 border border-slate-200">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm text-blue-700">lock</span>
                            Datos Oficiales CNOF (Solo Lectura — RN-01)
                        </span>
                        <span class="text-xs font-mono text-slate-500"><?= e($unitContext['codigo_cnof']) ?></span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs mb-3">
                        <div class="bg-white p-2.5 rounded border border-slate-200">
                            <span class="text-slate-500 block">Créditos Oficiales:</span>
                            <strong class="text-slate-900 text-sm"><?= (int)$unitContext['creditos'] ?> Créditos</strong>
                        </div>
                        <div class="bg-white p-2.5 rounded border border-slate-200">
                            <span class="text-slate-500 block">Total de Horas Semestrales:</span>
                            <strong class="text-slate-900 text-sm"><?= (int)$unitContext['horas'] ?> Horas (<?= (int)$unitContext['horas_teoricas'] ?>T + <?= (int)$unitContext['horas_practicas'] ?>P)</strong>
                        </div>
                        <div class="bg-white p-2.5 rounded border border-slate-200">
                            <span class="text-slate-500 block">Módulo Formativo:</span>
                            <strong class="text-slate-900"><?= e($unitContext['modulo_formativo']) ?></strong>
                        </div>
                    </div>
                    <div class="text-xs text-slate-700 bg-white p-3 rounded border border-slate-200">
                        <strong class="text-slate-900 block mb-0.5">Unidad de Competencia (Inmutable):</strong>
                        <?= e($unitContext['unidad_competencia']) ?>
                    </div>
                </div>

                <!-- Sumilla -->
                <div>
                    <h3 class="text-sm font-semibold text-slate-900 mb-1.5 flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-base text-blue-700">subject</span>
                        I. Sumilla
                    </h3>
                    <p class="text-sm text-slate-700 bg-slate-50/70 p-3.5 rounded-lg border border-slate-200 leading-relaxed" id="preview-sumilla">
                        <?= e($silaboData['sumilla'] ?? $unitContext['sumilla_base']) ?>
                    </p>
                </div>

                <!-- Capacidad de la Unidad Didáctica -->
                <div>
                    <h3 class="text-sm font-semibold text-slate-900 mb-1.5 flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-base text-blue-700">verified</span>
                        II. Capacidad de la Unidad Didáctica
                    </h3>
                    <p class="text-sm text-slate-700 bg-slate-50/70 p-3.5 rounded-lg border border-slate-200 leading-relaxed" id="preview-capacidad">
                        <?= e($silaboData['capacidad'] ?? $unitContext['capacidad_ud']) ?>
                    </p>
                </div>

                <!-- Indicadores de Logro Oficiales (Verificados por Guardrail Antialucinación) -->
                <div>
                    <h3 class="text-sm font-semibold text-slate-900 mb-2 flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-base text-emerald-600">fact_check</span>
                        III. Indicadores de Logro de la Capacidad (Verificados contra MySQL CNOF)
                    </h3>
                    <div class="space-y-2">
                        <?php foreach (($silaboData['indicadores'] ?? []) as $ind): ?>
                            <div class="p-3 rounded-lg bg-emerald-50/50 border border-emerald-200 flex items-start justify-between gap-3">
                                <div class="text-xs">
                                    <span class="font-mono font-bold text-emerald-800"><?= e($ind['codigo'] ?? 'IL') ?>:</span>
                                    <span class="text-slate-800 font-medium ml-1"><?= e($ind['descripcion'] ?? '') ?></span>
                                </div>
                                <span class="shrink-0 text-[11px] font-semibold px-2 py-0.5 rounded bg-white text-emerald-700 border border-emerald-200">
                                    <?= e($ind['semanas_sugeridas'] ?? 'Semanas 1-16') ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Competencias Transversales / Empleabilidad (Chips según Mockup 14.5) -->
                <div>
                    <h3 class="text-sm font-semibold text-slate-900 mb-2 flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-base text-blue-700">diversity_3</span>
                        IV. Competencias para la Empleabilidad (Transversales)
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        <?php foreach (($silaboData['competencias_transversales'] ?? []) as $comp): ?>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                <span class="material-symbols-outlined text-sm">check_circle</span>
                                <?= e((string)$comp) ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Contenido de Pestaña 2: PROGRAMACIÓN SEMANAL (16 Semanas Lectivas + 2 EFSRT = 18 Semanas) -->
            <div id="tab-panel-programacion" class="silabo-tab-panel hidden p-6">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">V. Programación de Actividades (16 Semanas Lectivas + 2 EFSRT)</h3>
                        <p class="text-xs text-slate-500">Total requerido por CNOF: <?= (int)$unitContext['horas'] ?> hrs (<?= (int)$unitContext['horas_teoricas'] ?> Teóricas + <?= (int)$unitContext['horas_practicas'] ?> Prácticas)</p>
                    </div>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded bg-blue-50 text-blue-700 border border-blue-200">
                        18 Semanas Normadas
                    </span>
                </div>
                <div class="overflow-x-auto max-h-[460px] border border-slate-200 rounded-lg">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead class="sticky top-0 bg-slate-100 border-b border-slate-200 text-slate-700 uppercase">
                            <tr>
                                <th class="py-2.5 px-3">Sem.</th>
                                <th class="py-2.5 px-3">Indicador</th>
                                <th class="py-2.5 px-3">Contenidos y Actividades de Aprendizaje</th>
                                <th class="py-2.5 px-3 text-center">Hrs (T/P)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            <?php foreach (($silaboData['programacion_semanal'] ?? []) as $sem): ?>
                                <tr class="<?= ($sem['tipo_semana'] ?? '') === 'EFSRT' ? 'bg-amber-50/70' : 'even:bg-slate-50' ?> hover:bg-blue-50 transition">
                                    <td class="py-2.5 px-3 font-bold text-slate-900 whitespace-nowrap">
                                        Semana <?= (int)$sem['semana'] ?>
                                        <?php if (($sem['tipo_semana'] ?? '') === 'EFSRT'): ?>
                                            <span class="block text-[10px] font-semibold text-amber-700">EFSRT</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-2.5 px-3 font-mono font-semibold text-blue-700 whitespace-nowrap">
                                        <?= e($sem['codigo_indicador'] ?? 'IL-01') ?>
                                    </td>
                                    <td class="py-2.5 px-3">
                                        <p class="font-medium text-slate-800"><?= e($sem['contenido'] ?? '') ?></p>
                                        <p class="text-slate-500 mt-0.5"><?= e($sem['actividad'] ?? '') ?></p>
                                    </td>
                                    <td class="py-2.5 px-3 text-center font-mono whitespace-nowrap">
                                        <?php if (($sem['tipo_semana'] ?? '') === 'EFSRT'): ?>
                                            <span class="text-amber-700 font-semibold">Práctica Real</span>
                                        <?php else: ?>
                                            <?= (int)($sem['horas_teoricas'] ?? 0) ?>T + <?= (int)($sem['horas_practicas'] ?? 0) ?>P
                                            <span class="block text-[10px] text-slate-500">(<?= (int)($sem['horas_semana'] ?? 0) ?> h)</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Contenido de Pestaña 3: MATRIZ DE EVALUACIÓN (EP, ET, EF, PC) -->
            <div id="tab-panel-evaluacion" class="silabo-tab-panel hidden p-6 space-y-4">
                <h3 class="text-sm font-semibold text-slate-900">VI. Matriz Institucional de Evaluación (EP, ET, EF, PC)</h3>
                <p class="text-xs text-slate-600">
                    <?= e($silaboData['evaluacion']['descripcion'] ?? 'Evaluación vigesimal (0 a 20). Nota mínima aprobatoria: 13 puntos.') ?>
                </p>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-200 text-center">
                        <span class="text-xs font-semibold text-slate-500 block">Evaluación Parcial (EP)</span>
                        <span class="text-xl font-bold text-blue-700 mt-1 block"><?= (int)($silaboData['evaluacion']['EP'] ?? 30) ?>%</span>
                    </div>
                    <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-200 text-center">
                        <span class="text-xs font-semibold text-slate-500 block">Ev. de Trabajo / Taller (ET)</span>
                        <span class="text-xl font-bold text-blue-700 mt-1 block"><?= (int)($silaboData['evaluacion']['ET'] ?? 30) ?>%</span>
                    </div>
                    <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-200 text-center">
                        <span class="text-xs font-semibold text-slate-500 block">Evaluación Final (EF)</span>
                        <span class="text-xl font-bold text-blue-700 mt-1 block"><?= (int)($silaboData['evaluacion']['EF'] ?? 30) ?>%</span>
                    </div>
                    <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-200 text-center">
                        <span class="text-xs font-semibold text-slate-500 block">Prácticas Calificadas (PC)</span>
                        <span class="text-xl font-bold text-blue-700 mt-1 block"><?= (int)($silaboData['evaluacion']['PC'] ?? 10) ?>%</span>
                    </div>
                </div>
                <div class="p-3.5 rounded-lg bg-blue-50 border border-blue-200 text-xs text-blue-900 font-mono">
                    <strong>Fórmula de Promedio Final:</strong> <?= e($silaboData['evaluacion']['formula'] ?? 'PF = 0.30(EP) + 0.30(ET) + 0.30(EF) + 0.10(PC)') ?>
                </div>
            </div>

            <!-- Contenido de Pestaña 4: ANEXOS, BIBLIOGRAFÍA Y LOGS GUARDRAIL -->
            <div id="tab-panel-anexos" class="silabo-tab-panel hidden p-6 space-y-5">
                <div>
                    <h3 class="text-sm font-semibold text-slate-900 mb-2">VII. Metodología</h3>
                    <p class="text-xs text-slate-700 bg-slate-50 p-3 rounded-lg border border-slate-200">
                        <?= e($silaboData['metodologia'] ?? '') ?>
                    </p>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-slate-900 mb-2">VIII. Bibliografía Oficial CNOF</h3>
                    <ul class="list-disc list-inside text-xs text-slate-700 space-y-1 bg-slate-50 p-3.5 rounded-lg border border-slate-200">
                        <?php foreach (($silaboData['bibliografia'] ?? []) as $bib): ?>
                            <li><?= e((string)$bib) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-slate-900 mb-2 flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-base text-emerald-600">shield</span>
                        Trazabilidad del Guardrail Antialucinación (HU-08 Escenario 3)
                    </h3>
                    <div class="space-y-2 text-xs">
                        <?php foreach (($silaboData['meta_rag']['guardrail_logs'] ?? [['attempt' => 1, 'status' => 'APPROVED_BY_GUARDRAIL', 'message' => 'Validado contra MySQL CNOF.']]) as $glog): ?>
                            <div class="p-2.5 rounded border <?= ($glog['status'] ?? '') === 'REJECTED_HALLUCINATION' ? 'bg-amber-50 border-amber-200 text-amber-800' : 'bg-emerald-50 border-emerald-200 text-emerald-800' ?>">
                                <strong>Intento #<?= (int)($glog['attempt'] ?? 1) ?> [<?= e($glog['status'] ?? '') ?>]:</strong>
                                <?= e($glog['message'] ?? '') ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- COLUMNA DERECHA (5 cols): Panel de Edición Manual + Validación Poka-Yoke (Mockup 14.5 y 14.6) -->
        <div class="lg:col-span-5 bg-white rounded-xl border border-slate-200 shadow-sm flex flex-col overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50/60">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-blue-700">edit_note</span>
                    <h2 class="text-lg font-semibold text-slate-800">Edición Manual</h2>
                </div>
                <!-- Interruptor Toggle "Modo Edición" (HU-08 Escenario 2 / Mockup 14.5) -->
                <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                    <span class="text-xs font-semibold text-slate-700">Modo Edición</span>
                    <input type="checkbox" id="toggle-edit-mode" checked onchange="toggleSilaboEditMode(this.checked)" class="sr-only peer">
                    <div class="w-10 h-5 bg-slate-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all relative peer-checked:bg-blue-700"></div>
                </label>
            </div>

            <!-- Barra de Herramientas de Formato Enriquecido (Mockup 14.5: B, I, U, listas, alineación) -->
            <div class="px-6 py-2 bg-slate-100 border-b border-slate-200 flex items-center gap-1 text-slate-600">
                <button type="button" onclick="insertFormatTag('**')" title="Negrita" class="p-1.5 rounded hover:bg-white hover:text-slate-900 transition">
                    <span class="material-symbols-outlined text-base">format_bold</span>
                </button>
                <button type="button" onclick="insertFormatTag('_')" title="Cursiva" class="p-1.5 rounded hover:bg-white hover:text-slate-900 transition">
                    <span class="material-symbols-outlined text-base">format_italic</span>
                </button>
                <button type="button" onclick="insertFormatTag('• ')" title="Viñeta" class="p-1.5 rounded hover:bg-white hover:text-slate-900 transition">
                    <span class="material-symbols-outlined text-base">format_list_bulleted</span>
                </button>
                <span class="h-4 w-px bg-slate-300 mx-1"></span>
                <span class="text-[11px] text-slate-500">CNOF Protegido: Créditos (<?= (int)$unitContext['creditos'] ?>) y Horas (<?= (int)$unitContext['horas'] ?> h) bloqueados (RN-01)</span>
            </div>

            <form method="POST" action="<?= url('/docente/silabo/save') ?>" id="form-save-silabo" class="p-6 space-y-4 flex-1 flex flex-col justify-between">
                <input type="hidden" name="documento_id" value="<?= (int)$currentDoc['id'] ?>">
                <input type="hidden" name="docente_unidad_id" value="<?= (int)$selectedDuId ?>">

                <div class="space-y-4">
                    <!-- Sumilla Editable -->
                    <div>
                        <label for="input_sumilla" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                            Sumilla de la Unidad Didáctica
                        </label>
                        <textarea id="input_sumilla"
                                  name="sumilla"
                                  rows="3"
                                  required
                                  class="silabo-editable w-full px-3 py-2 rounded-md border border-slate-300 text-sm text-slate-900 focus:ring-2 focus:ring-blue-500 focus:outline-none"><?= e($silaboData['sumilla'] ?? $unitContext['sumilla_base']) ?></textarea>
                    </div>

                    <!-- Capacidad Editable -->
                    <div>
                        <label for="input_capacidad" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                            Capacidad Técnica
                        </label>
                        <textarea id="input_capacidad"
                                  name="capacidad"
                                  rows="2"
                                  required
                                  class="silabo-editable w-full px-3 py-2 rounded-md border border-slate-300 text-sm text-slate-900 focus:ring-2 focus:ring-blue-500 focus:outline-none"><?= e($silaboData['capacidad'] ?? $unitContext['capacidad_ud']) ?></textarea>
                    </div>

                    <!-- Estrategias Metodológicas Editables -->
                    <div>
                        <label for="input_metodologia" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                            Metodología y Estrategias Didácticas
                        </label>
                        <textarea id="input_metodologia"
                                  name="metodologia"
                                  rows="2"
                                  required
                                  class="silabo-editable w-full px-3 py-2 rounded-md border border-slate-300 text-sm text-slate-900 focus:ring-2 focus:ring-blue-500 focus:outline-none"><?= e($silaboData['metodologia'] ?? '') ?></textarea>
                    </div>

                    <!-- Validación Matemática de Horas Programadas vs Créditos CNOF (HU-08 RN-04 / Poka-Yoke) -->
                    <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-200">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-semibold text-slate-800">Distribución de Horas en 16 Semanas (RN-04)</span>
                            <span class="text-xs font-mono font-bold text-blue-700">
                                Meta CNOF: <?= (int)$unitContext['horas'] ?> h (<?= (int)$unitContext['creditos'] ?> crd.)
                            </span>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="horas_teo_prog" class="block text-xs text-slate-600 mb-1">
                                    Horas Teóricas (Oficial: <?= (int)$unitContext['horas_teoricas'] ?>h)
                                </label>
                                <input type="number"
                                       id="horas_teo_prog"
                                       name="horas_teoricas_programadas"
                                       value="<?= (int)($silaboData['horas_teoricas_programadas'] ?? $unitContext['horas_teoricas']) ?>"
                                       oninput="validarPokaYokeSilabo()"
                                       class="silabo-editable w-full h-9 px-3 rounded border border-slate-300 text-sm font-mono">
                            </div>
                            <div>
                                <label for="horas_prac_prog" class="block text-xs text-slate-600 mb-1">
                                    Horas Prácticas (Oficial: <?= (int)$unitContext['horas_practicas'] ?>h)
                                </label>
                                <input type="number"
                                       id="horas_prac_prog"
                                       name="horas_practicas_programadas"
                                       value="<?= (int)($silaboData['horas_practicas_programadas'] ?? $unitContext['horas_practicas']) ?>"
                                       oninput="validarPokaYokeSilabo()"
                                       class="silabo-editable w-full h-9 px-3 rounded border border-slate-300 text-sm font-mono">
                            </div>
                        </div>
                        <p id="alerta-horas-creditos" class="hidden mt-2 text-xs font-semibold text-red-600 flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm">error</span>
                            <span>Los créditos no coinciden con las horas programadas.</span>
                        </p>
                    </div>

                    <!-- Ponderaciones de Evaluación (EP, ET, EF, PC = 100%) -->
                    <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-200">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-semibold text-slate-800">Ponderación de Evaluación (%)</span>
                            <span id="badge-suma-eval" class="text-xs font-mono font-bold text-emerald-700">Total: 100%</span>
                        </div>
                        <div class="grid grid-cols-4 gap-2">
                            <div>
                                <label class="block text-[11px] text-slate-500">EP (%)</label>
                                <input type="number" id="eval_ep" name="eval_ep" value="<?= (int)($silaboData['evaluacion']['EP'] ?? 30) ?>"
                                       oninput="validarPokaYokeSilabo()"
                                       class="silabo-editable w-full h-9 px-2 rounded border border-slate-300 text-xs font-mono text-center">
                            </div>
                            <div>
                                <label class="block text-[11px] text-slate-500">ET (%)</label>
                                <input type="number" id="eval_et" name="eval_et" value="<?= (int)($silaboData['evaluacion']['ET'] ?? 30) ?>"
                                       oninput="validarPokaYokeSilabo()"
                                       class="silabo-editable w-full h-9 px-2 rounded border border-slate-300 text-xs font-mono text-center">
                            </div>
                            <div>
                                <label class="block text-[11px] text-slate-500">EF (%)</label>
                                <input type="number" id="eval_ef" name="eval_ef" value="<?= (int)($silaboData['evaluacion']['EF'] ?? 30) ?>"
                                       oninput="validarPokaYokeSilabo()"
                                       class="silabo-editable w-full h-9 px-2 rounded border border-slate-300 text-xs font-mono text-center">
                            </div>
                            <div>
                                <label class="block text-[11px] text-slate-500">PC (%)</label>
                                <input type="number" id="eval_pc" name="eval_pc" value="<?= (int)($silaboData['evaluacion']['PC'] ?? 10) ?>"
                                       oninput="validarPokaYokeSilabo()"
                                       class="silabo-editable w-full h-9 px-2 rounded border border-slate-300 text-xs font-mono text-center">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Botones de Acción con Prevención de Errores Poka-Yoke (Design System Sección 2) -->
                <div class="pt-4 border-t border-slate-200 flex flex-col sm:flex-row gap-2">
                    <button type="submit"
                            name="accion"
                            value="guardar"
                            id="btn-save-silabo"
                            class="flex-1 min-h-[40px] px-4 py-2 rounded-md bg-white border border-slate-300 text-slate-800 hover:bg-slate-100 font-semibold text-xs flex items-center justify-center gap-1.5 transition disabled:opacity-50 disabled:cursor-not-allowed">
                        <span class="material-symbols-outlined text-base">save</span>
                        Guardar Cambios
                    </button>
                    <button type="submit"
                            name="accion"
                            value="aprobar"
                            id="btn-approve-silabo"
                            class="flex-1 min-h-[40px] px-4 py-2 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs shadow-sm flex items-center justify-center gap-1.5 transition disabled:opacity-50 disabled:cursor-not-allowed">
                        <span class="material-symbols-outlined text-base">task_alt</span>
                        Validar y Aprobar Sílabo
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabla Inferior: Historial de Versiones del Sílabo (Mockup 14.5 / 14.6 — Data Table Zebra-Striped) -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold text-slate-800">Historial de Versiones del Sílabo</h2>
                <p class="text-xs text-slate-500">Versiones generadas y editadas para la unidad didáctica <?= e($unitContext['unidad_nombre']) ?></p>
            </div>
            <span class="text-xs text-slate-500">Mostrando <?= count($history) ?> registros (máx. 15 por vista)</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-100 border-b border-slate-200 text-xs font-semibold text-slate-700 uppercase tracking-wider">
                        <th class="py-3 px-4">Código</th>
                        <th class="py-3 px-4">Versión</th>
                        <th class="py-3 px-4">Fecha de Generación</th>
                        <th class="py-3 px-4">Latencia IA</th>
                        <th class="py-3 px-4">Estado</th>
                        <th class="py-3 px-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    <?php foreach ($history as $item): ?>
                        <tr class="even:bg-slate-50 hover:bg-blue-50 transition <?= (int)$item['id'] === (int)$currentDoc['id'] ? 'bg-blue-50/40' : '' ?>">
                            <td class="py-3 px-4 font-mono font-semibold text-slate-900"><?= e($item['codigo_documento']) ?></td>
                            <td class="py-3 px-4 font-mono text-xs text-slate-700"><?= e($item['version']) ?></td>
                            <td class="py-3 px-4 text-slate-600"><?= e(date('d/m/Y H:i', strtotime($item['fecha_generacion']))) ?></td>
                            <td class="py-3 px-4 text-slate-600"><?= number_format((float)($item['latencia_ia_segundos'] ?? 0), 2) ?> s</td>
                            <td class="py-3 px-4">
                                <?php if ($item['estado'] === 'Aprobado'): ?>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="material-symbols-outlined text-sm">check_circle</span> Aprobado
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                        <span class="material-symbols-outlined text-sm">pending</span> Borrador
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="<?= url('/docente/silabo?du_id=' . (int)$selectedDuId . '&doc_id=' . (int)$item['id']) ?>"
                                       class="px-2.5 py-1 rounded border border-slate-300 bg-white hover:bg-slate-100 text-xs font-medium text-slate-700">
                                        Ver
                                    </a>
                                    <a href="<?= url('/docente/silabo/export?doc_id=' . (int)$item['id'] . '&format=pdf') ?>"
                                       target="_blank"
                                       class="px-2.5 py-1 rounded border border-slate-300 bg-white hover:bg-slate-100 text-xs font-medium text-blue-700">
                                        Descargar
                                    </a>
                                    <?php if ((int)$item['id'] !== (int)$currentDoc['id']): ?>
                                        <form method="POST" action="<?= url('/docente/silabo/restore') ?>" class="inline">
                                            <input type="hidden" name="documento_id" value="<?= (int)$item['id'] ?>">
                                            <input type="hidden" name="docente_unidad_id" value="<?= (int)$selectedDuId ?>">
                                            <button type="submit" class="px-2.5 py-1 rounded border border-blue-200 bg-blue-50 hover:bg-blue-100 text-xs font-medium text-blue-700">
                                                Restaurar
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php elseif (!empty($unitContext)): ?>
    <!-- Estado vacío inicial antes de generar el primer sílabo -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-10 text-center">
        <div class="w-14 h-14 mx-auto mb-3 rounded-full bg-blue-50 text-blue-700 flex items-center justify-center">
            <span class="material-symbols-outlined text-3xl">smart_toy</span>
        </div>
        <h2 class="text-lg font-semibold text-slate-900">Unidad lista para Generación Asistida con IA</h2>
        <p class="text-sm text-slate-600 max-w-xl mx-auto mt-1">
            Haga clic en el botón superior <strong>"Generar Sílabo"</strong> para que el motor RAG estructure las 16 semanas lectivas + 2 de EFSRT alineadas al CNOF.
        </p>
    </div>
<?php endif; ?>

<script>
    const EXPECTED_TEORICAS = <?= (int)($unitContext['horas_teoricas'] ?? 36) ?>;
    const EXPECTED_PRACTICAS = <?= (int)($unitContext['horas_practicas'] ?? 54) ?>;
    const EXPECTED_TOTAL_HORAS = <?= (int)($unitContext['horas'] ?? 90) ?>;

    function switchSilaboTab(tabName) {
        document.querySelectorAll('.silabo-tab-panel').forEach(el => el.classList.add('hidden'));
        document.querySelectorAll('.silabo-tab-btn').forEach(btn => {
            btn.classList.remove('border-blue-700', 'text-blue-700');
            btn.classList.add('border-transparent', 'text-slate-600');
        });
        const panel = document.getElementById('tab-panel-' + tabName);
        const btn = document.getElementById('tab-btn-' + tabName);
        if (panel) panel.classList.remove('hidden');
        if (btn) {
            btn.classList.add('border-blue-700', 'text-blue-700');
            btn.classList.remove('border-transparent', 'text-slate-600');
        }
    }

    function toggleSilaboEditMode(enabled) {
        document.querySelectorAll('.silabo-editable').forEach(input => {
            input.readOnly = !enabled;
            if (!enabled) {
                input.classList.add('bg-slate-100', 'text-slate-500');
            } else {
                input.classList.remove('bg-slate-100', 'text-slate-500');
            }
        });
    }

    function insertFormatTag(tag) {
        const textarea = document.getElementById('input_sumilla');
        if (!textarea || textarea.readOnly) return;
        const start = textarea.selectionStart;
        const end = textarea.selectionEnd;
        const text = textarea.value;
        const selected = text.substring(start, end) || 'texto destacado';
        textarea.value = text.substring(0, start) + tag + selected + (tag === '• ' ? '' : tag) + text.substring(end);
        textarea.focus();
    }

    // Validador Poka-Yoke en tiempo real (Design System Sección 2 / HU-08 RN-04)
    function validarPokaYokeSilabo() {
        const hTeo = parseInt(document.getElementById('horas_teo_prog')?.value || '0', 10);
        const hPrac = parseInt(document.getElementById('horas_prac_prog')?.value || '0', 10);
        const ep = parseInt(document.getElementById('eval_ep')?.value || '0', 10);
        const et = parseInt(document.getElementById('eval_et')?.value || '0', 10);
        const ef = parseInt(document.getElementById('eval_ef')?.value || '0', 10);
        const pc = parseInt(document.getElementById('eval_pc')?.value || '0', 10);

        const hoursOk = (hTeo === EXPECTED_TEORICAS && hPrac === EXPECTED_PRACTICAS && (hTeo + hPrac) === EXPECTED_TOTAL_HORAS);
        const evalSum = ep + et + ef + pc;
        const evalOk = (evalSum === 100);

        const alertaHoras = document.getElementById('alerta-horas-creditos');
        if (alertaHoras) {
            alertaHoras.classList.toggle('hidden', hoursOk);
        }

        const badgeEval = document.getElementById('badge-suma-eval');
        if (badgeEval) {
            badgeEval.textContent = 'Total: ' + evalSum + '%';
            badgeEval.className = evalOk
                ? 'text-xs font-mono font-bold text-emerald-700'
                : 'text-xs font-mono font-bold text-red-600';
        }

        const btnSave = document.getElementById('btn-save-silabo');
        const btnApprove = document.getElementById('btn-approve-silabo');
        if (btnSave) btnSave.disabled = !(hoursOk && evalOk);
        if (btnApprove) btnApprove.disabled = !(hoursOk && evalOk);
    }

    function activarSkeletonSilabo() {
        const loader = document.getElementById('silabo-skeleton-loader');
        const workspace = document.getElementById('silabo-workspace-content');
        if (loader) loader.classList.remove('hidden');
        if (workspace) workspace.classList.add('opacity-40', 'pointer-events-none');
        const bar = document.getElementById('skeleton-progress-bar');
        if (bar) {
            setTimeout(() => { bar.style.width = '65%'; }, 150);
            setTimeout(() => { bar.style.width = '92%'; }, 400);
        }
    }
</script>
