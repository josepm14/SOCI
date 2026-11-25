<!-- Encabezado Institucional (Mockup 14.9: Módulo Instrumento de Evaluación - HU-10) -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
            <a href="<?= url('/dashboard') ?>" class="hover:text-blue-600">Inicio</a>
            <span>/</span>
            <span>Copilotaje Pedagógico IA</span>
            <span>/</span>
            <span class="text-slate-800 font-medium">Instrumento de Evaluación (HU-10)</span>
        </div>
        <h1 class="text-2xl font-semibold text-slate-900 flex items-center gap-2.5">
            <span class="material-symbols-outlined text-blue-700 text-3xl">rule</span>
            Generación Asistida de Instrumentos de Evaluación (20 Puntos)
        </h1>
        <p class="text-sm text-slate-600 mt-0.5">
            Listas de Cotejo y Rúbricas Analíticas con nómina de estudiantes, alineadas a la Sesión de Aprendizaje y escala vigesimal MINEDU.
        </p>
    </div>

    <div class="flex items-center gap-2">
        <?php if (!empty($selectedSession)): ?>
            <a href="<?= url('/docente/sesion?du_id=' . (int)$selectedSession['docente_unidad_id'] . '&doc_id=' . (int)$selectedSession['sesion_id']) ?>"
               class="min-h-[40px] px-3.5 rounded-md bg-white border border-slate-300 text-slate-700 hover:bg-slate-100 text-xs font-semibold flex items-center gap-1.5 transition">
                <span class="material-symbols-outlined text-base text-blue-700">auto_awesome</span>
                Ver Sesión Origen (HU-09)
            </a>
        <?php endif; ?>
        <a href="<?= url('/repositorio') ?>"
           class="min-h-[40px] px-3.5 rounded-md bg-white border border-slate-300 text-slate-700 hover:bg-slate-100 text-xs font-semibold flex items-center gap-1.5 transition">
            <span class="material-symbols-outlined text-base text-slate-700">folder_managed</span>
            Repositorio (HU-11)
        </a>
    </div>
</div>

<!-- Barra Superior de Selección Anclada a la Sesión (Ley de Hick — Mockup 14.9) -->
<div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 mb-6">
    <form method="POST" action="<?= url('/docente/evaluacion/generate') ?>" id="form-generate-eval" onsubmit="activarSkeletonEval()">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <!-- 1. Selector de Sesión de Aprendizaje Guardada (HU-10 Escenario 1) -->
            <div class="md:col-span-5">
                <label for="select_sesion_id" class="block text-sm font-medium text-slate-700 mb-1">
                    1. Sesión de Aprendizaje Vinculada (Escenario 1)
                </label>
                <select id="select_sesion_id"
                        name="sesion_id"
                        onchange="window.location.href='<?= url('/docente/evaluacion?sesion_id=') ?>' + this.value"
                        class="w-full h-10 px-3 py-2 rounded-md border border-slate-300 bg-white text-slate-900 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <?php foreach ($availableSessions as $ses): ?>
                        <option value="<?= (int)$ses['sesion_id'] ?>" <?= (int)$ses['sesion_id'] === (int)$selectedSesionId ? 'selected' : '' ?>>
                            <?= e($ses['codigo_documento']) ?> — <?= e($ses['unidad_nombre']) ?> (<?= e($ses['codigo_indicador'] ?? 'IL-01') ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- 2. Programa de Estudios (Solo Lectura) -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">2. Programa</label>
                <input type="text"
                       readonly
                       value="<?= e($selectedSession['nombre_programa'] ?? $unitContext['nombre_programa'] ?? 'Diseño Gráfico') ?>"
                       class="w-full h-10 px-3 py-2 rounded-md border border-slate-200 bg-slate-100 text-slate-600 text-sm cursor-not-allowed">
            </div>

            <!-- 3. Unidad Didáctica (Solo Lectura) -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">3. Unidad Didáctica</label>
                <input type="text"
                       readonly
                       value="<?= e($selectedSession['unidad_nombre'] ?? $unitContext['unidad_nombre'] ?? '') ?>"
                       class="w-full h-10 px-3 py-2 rounded-md border border-slate-200 bg-slate-100 text-slate-600 text-sm cursor-not-allowed">
            </div>

            <!-- 4. Botón Principal: Generar Instrumento con IA -->
            <div class="md:col-span-3">
                <input type="hidden" name="subtipo_instrumento" id="hidden_subtipo_gen" value="<?= e($currentDoc['subtipo_instrumento'] ?? 'Lista_Cotejo') ?>">
                <input type="hidden" name="incluir_transversales" id="hidden_transversales_gen" value="0">
                <button type="submit"
                        <?= empty($availableSessions) ? 'disabled' : '' ?>
                        class="w-full min-h-[40px] px-4 py-2 rounded-md bg-blue-700 hover:bg-blue-800 text-white font-medium text-sm shadow-sm flex items-center justify-center gap-2 transition disabled:opacity-50 disabled:cursor-not-allowed">
                    <span class="material-symbols-outlined text-lg">auto_awesome</span>
                    <span>Generar Instrumento</span>
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Skeleton Loader + Barra de Progreso (Visibilidad del Estado del Sistema de Nielsen) -->
<div id="eval-skeleton-loader" class="hidden bg-white rounded-xl border border-blue-200 shadow-sm p-6 mb-6">
    <div class="flex items-center justify-between mb-3">
        <div class="flex items-center gap-2.5">
            <span class="material-symbols-outlined text-blue-700 animate-spin">autorenew</span>
            <span class="text-sm font-semibold text-slate-800">
                Estructurando matriz de evaluación vigesimal (20 pts) y nómina de estudiantes alineada a la sesión...
            </span>
        </div>
        <span class="text-xs font-mono text-blue-700 font-semibold">Escala MINEDU: 20 pts</span>
    </div>
    <div class="w-full bg-slate-100 rounded-full h-2.5 mb-5 overflow-hidden">
        <div class="bg-blue-700 h-2.5 rounded-full transition-all duration-300" style="width: 75%"></div>
    </div>
    <div class="space-y-3 animate-pulse">
        <div class="h-10 bg-slate-200 rounded w-full"></div>
        <div class="h-48 bg-slate-100 rounded-lg border border-slate-200"></div>
    </div>
</div>

<?php if (!empty($currentDoc) && !empty($instrumentoData)): ?>
    <?php
        $subtipoActual = (string)($instrumentoData['subtipo_instrumento'] ?? $currentDoc['subtipo_instrumento'] ?? 'Lista_Cotejo');
        if ($subtipoActual === 'No_Aplica') {
            $subtipoActual = 'Lista_Cotejo';
        }
        $criterios = $instrumentoData['criterios'] ?? [];
        $nomina = $instrumentoData['nomina_estudiantes'] ?? [];
        $sumaActual = 0;
        foreach ($criterios as $c) {
            $sumaActual += (int)($c['puntaje_maximo'] ?? 0);
        }
    ?>

    <!-- Pestañas Superiores de Modo (Mockup 14.9: Lista de Cotejo | Rúbrica Analítica — HU-10 Escenario 2) -->
    <div class="flex items-center gap-2 mb-6">
        <button type="button"
                onclick="seleccionarModoInstrumento('Lista_Cotejo')"
                id="tab-modo-lista"
                class="min-h-[40px] px-5 py-2 rounded-lg text-sm font-semibold flex items-center gap-2 transition <?= $subtipoActual === 'Lista_Cotejo' ? 'bg-blue-700 text-white shadow-sm' : 'bg-white border border-slate-300 text-slate-700 hover:bg-slate-100' ?>">
            <span class="material-symbols-outlined text-lg">checklist</span>
            Lista de Cotejo (Sí / No)
        </button>
        <button type="button"
                onclick="seleccionarModoInstrumento('Rubrica_Analitica')"
                id="tab-modo-rubrica"
                class="min-h-[40px] px-5 py-2 rounded-lg text-sm font-semibold flex items-center gap-2 transition <?= $subtipoActual === 'Rubrica_Analitica' ? 'bg-blue-700 text-white shadow-sm' : 'bg-white border border-slate-300 text-slate-700 hover:bg-slate-100' ?>">
            <span class="material-symbols-outlined text-lg">grid_on</span>
            Rúbrica Analítica (Inicio / Proceso / Logrado)
        </button>
    </div>

    <!-- Workspace Principal en 2 Columnas (Mockup 14.9: Panel Izquierdo "Asistente IA" + Panel Derecho "Vista Previa del Instrumento") -->
    <div id="eval-workspace-content" class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8">

        <!-- COLUMNA IZQUIERDA (3 cols): Asistente IA de Configuración del Instrumento (Mockup 14.9) -->
        <div class="lg:col-span-3 space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
                <div class="flex items-center gap-2 pb-3 mb-4 border-b border-slate-200">
                    <span class="material-symbols-outlined text-blue-700">smart_toy</span>
                    <h2 class="text-base font-semibold text-slate-900">Asistente IA</h2>
                </div>

                <!-- Selector Radio: Tipo de Instrumento (HU-10 Escenario 2) -->
                <div class="mb-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Tipo de Instrumento</p>
                    <div class="space-y-2 text-xs">
                        <label class="flex items-center gap-2.5 p-2.5 rounded-lg border cursor-pointer <?= $subtipoActual === 'Lista_Cotejo' ? 'bg-blue-50 border-blue-200 text-blue-900 font-semibold' : 'border-slate-200 text-slate-700' ?>">
                            <input type="radio"
                                   name="radio_tipo_inst"
                                   value="Lista_Cotejo"
                                   <?= $subtipoActual === 'Lista_Cotejo' ? 'checked' : '' ?>
                                   onchange="seleccionarModoInstrumento('Lista_Cotejo')"
                                   class="text-blue-700 focus:ring-blue-500">
                            <span>Lista de Cotejo (Sí / No)</span>
                        </label>
                        <label class="flex items-center gap-2.5 p-2.5 rounded-lg border cursor-pointer <?= $subtipoActual === 'Rubrica_Analitica' ? 'bg-blue-50 border-blue-200 text-blue-900 font-semibold' : 'border-slate-200 text-slate-700' ?>">
                            <input type="radio"
                                   name="radio_tipo_inst"
                                   value="Rubrica_Analitica"
                                   <?= $subtipoActual === 'Rubrica_Analitica' ? 'checked' : '' ?>
                                   onchange="seleccionarModoInstrumento('Rubrica_Analitica')"
                                   class="text-blue-700 focus:ring-blue-500">
                            <span>Rúbrica Analítica (Niveles)</span>
                        </label>
                    </div>
                </div>

                <!-- Checkboxes: Criterios de Evaluación (Mockup 14.9) -->
                <div class="mb-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Criterios de Evaluación (CNOF)</p>
                    <div class="space-y-2 text-xs text-slate-700">
                        <label class="flex items-center gap-2 p-2 rounded bg-emerald-50/60 border border-emerald-200 text-emerald-900">
                            <input type="checkbox" checked disabled class="rounded text-emerald-600">
                            <span class="font-medium">Indicador de Logro de la Sesión</span>
                        </label>
                        <label class="flex items-center gap-2 p-2 rounded bg-emerald-50/60 border border-emerald-200 text-emerald-900">
                            <input type="checkbox" checked disabled class="rounded text-emerald-600">
                            <span class="font-medium">Contenidos Programáticos</span>
                        </label>
                        <label class="flex items-center gap-2 p-2 rounded border border-slate-200 cursor-pointer hover:bg-slate-50">
                            <input type="checkbox"
                                   id="chk_transversales"
                                   <?= !empty($instrumentoData['incluye_transversales']) ? 'checked' : '' ?>
                                   onchange="document.getElementById('hidden_transversales_gen').value = this.checked ? '1' : '0'"
                                   class="rounded text-blue-700 focus:ring-blue-500">
                            <span>Competencias Transversales</span>
                        </label>
                    </div>
                </div>

                <!-- Botón Rápido para Regenerar con el Tipo Seleccionado -->
                <button type="button"
                        onclick="document.getElementById('form-generate-eval').requestSubmit()"
                        class="w-full min-h-[40px] px-4 py-2 rounded-md bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 font-semibold text-xs flex items-center justify-center gap-1.5 transition">
                    <span class="material-symbols-outlined text-base">refresh</span>
                    Re-estructurar con IA (20 pts)
                </button>
            </div>
        </div>

        <!-- COLUMNA DERECHA (9 cols): Vista Previa del Instrumento + Matriz con Nómina + Edición Vigesimal (Mockup 14.9) -->
        <div class="lg:col-span-9 bg-white rounded-xl border border-slate-200 shadow-sm flex flex-col overflow-hidden">

            <form method="POST" action="<?= url('/docente/evaluacion/save') ?>" id="form-save-eval">
                <input type="hidden" name="documento_id" value="<?= (int)$currentDoc['id'] ?>">
                <input type="hidden" name="sesion_id" value="<?= (int)$selectedSesionId ?>">
                <input type="hidden" name="subtipo_instrumento" id="input_subtipo_save" value="<?= e($subtipoActual) ?>">

                <!-- Cabecera de Acciones del Panel Derecho (Mockup 14.9: Editar | Exportar | Guardar) -->
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/60 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-blue-700">table_View</span>
                        <h2 class="text-lg font-semibold text-slate-800">Vista Previa del Instrumento</h2>
                        <span class="text-xs font-mono px-2.5 py-0.5 rounded bg-slate-200 text-slate-800 font-semibold">
                            <?= e($currentDoc['codigo_documento']) ?> (<?= e($currentDoc['version']) ?>)
                        </span>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <a href="<?= url('/docente/evaluacion/export?doc_id=' . (int)$currentDoc['id'] . '&format=pdf') ?>"
                           target="_blank"
                           class="min-h-[38px] px-3 rounded-md bg-white border border-slate-300 text-slate-700 hover:bg-slate-100 text-xs font-semibold flex items-center gap-1.5 transition">
                            <span class="material-symbols-outlined text-base text-red-600">picture_as_pdf</span>
                            Exportar PDF
                        </a>
                        <a href="<?= url('/docente/evaluacion/export?doc_id=' . (int)$currentDoc['id'] . '&format=csv') ?>"
                           class="min-h-[38px] px-3 rounded-md bg-white border border-slate-300 text-slate-700 hover:bg-slate-100 text-xs font-semibold flex items-center gap-1.5 transition">
                            <span class="material-symbols-outlined text-base text-emerald-600">table_chart</span>
                            Exportar Excel / CSV
                        </a>
                        <button type="submit"
                                name="accion"
                                value="guardar"
                                id="btn-save-eval"
                                class="min-h-[38px] px-3.5 rounded-md bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold shadow-sm flex items-center gap-1.5 transition disabled:opacity-50 disabled:cursor-not-allowed">
                            <span class="material-symbols-outlined text-base">save</span>
                            Guardar
                        </button>
                        <button type="submit"
                                name="accion"
                                value="aprobar"
                                id="btn-approve-eval"
                                class="min-h-[38px] px-3.5 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm flex items-center gap-1.5 transition disabled:opacity-50 disabled:cursor-not-allowed">
                            <span class="material-symbols-outlined text-base">task_alt</span>
                            Aprobar
                        </button>
                    </div>
                </div>

                <div class="p-6 space-y-6">
                    <!-- 1. Encabezado Institucional del Instrumento (HU-10 Escenario 3.1 y Mockup 14.9) -->
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                        <div class="flex flex-wrap items-center justify-between gap-2 pb-2.5 mb-3 border-b border-slate-200">
                            <span class="text-sm font-bold text-slate-900 uppercase" id="titulo-instrumento-preview">
                                <?= $subtipoActual === 'Rubrica_Analitica' ? 'RÚBRICA ANALÍTICA DE EVALUACIÓN' : 'LISTA DE COTEJO DE DESEMPEÑO' ?> — <?= e($currentDoc['institucion_nombre'] ?? 'IESTP Todas las Artes') ?>
                            </span>
                            <span class="text-xs font-semibold text-blue-700 bg-blue-50 px-2.5 py-0.5 rounded border border-blue-200">
                                Sesión Anclada: <?= e($instrumentoData['codigo_sesion_origen'] ?? 'SA-2025-11-001') ?>
                            </span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
                            <div>
                                <span class="text-slate-500 block">Programa de Estudios:</span>
                                <strong class="text-slate-900"><?= e($currentDoc['nombre_programa']) ?></strong>
                            </div>
                            <div>
                                <span class="text-slate-500 block">Unidad Didáctica:</span>
                                <strong class="text-slate-900"><?= e($currentDoc['unidad_nombre']) ?></strong>
                            </div>
                            <div>
                                <span class="text-slate-500 block">Docente Responsable:</span>
                                <strong class="text-slate-900"><?= e($currentDoc['docente_nombre']) ?></strong>
                            </div>
                            <div>
                                <span class="text-slate-500 block">Fecha / Semestre:</span>
                                <strong class="text-slate-900"><?= e(date('d/m/Y')) ?> (<?= e($currentDoc['semestre']) ?>)</strong>
                            </div>
                        </div>
                        <div class="mt-3 pt-2.5 border-t border-slate-200 text-xs grid grid-cols-1 md:grid-cols-2 gap-2">
                            <div>
                                <span class="font-semibold text-slate-600">Indicador de Logro (CNOF):</span>
                                <span class="text-slate-800 ml-1"><?= e($instrumentoData['indicador_logro'] ?? '') ?></span>
                            </div>
                            <div>
                                <span class="font-semibold text-slate-600">Contenidos Evaluados:</span>
                                <span class="text-slate-800 ml-1"><?= e($instrumentoData['contenidos_evaluados'] ?? $instrumentoData['contenidos'] ?? 'Elementos técnicos de la sesión.') ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Editor de Criterios y Pesos Vigesimales (HU-10 Escenario 4 y RN-01: Suma exacta = 20 puntos) -->
                    <div>
                        <div class="flex items-center justify-between mb-2.5">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-blue-700 flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-base">tune</span>
                                CONFIGURACIÓN Y EDICIÓN MANUAL DE CRITERIOS PONDERADOS (ESCALA VIGESIMAL: 20 PTS)
                            </h3>
                            <span class="text-xs text-slate-500">Modifique el texto o puntaje de cada criterio; el sistema recalcula en vivo.</span>
                        </div>

                        <div class="overflow-x-auto border border-slate-200 rounded-lg">
                            <table class="w-full text-left border-collapse text-xs">
                                <thead>
                                    <tr class="bg-slate-100 border-b border-slate-200 text-slate-700 uppercase">
                                        <th class="py-2.5 px-3 w-14">Cód.</th>
                                        <th class="py-2.5 px-3">Criterio de Evaluación (Alineado a la Sesión)</th>
                                        <th class="py-2.5 px-3 col-rubrica-descriptor <?= $subtipoActual === 'Rubrica_Analitica' ? '' : 'hidden' ?>">Descriptores por Nivel (Inicio / Proceso / Logrado)</th>
                                        <th class="py-2.5 px-3 w-28 text-center">Puntaje Máx.</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200">
                                    <?php foreach ($criterios as $idx => $crit): ?>
                                        <tr class="even:bg-slate-50">
                                            <td class="p-2.5 font-mono font-bold text-blue-700">
                                                C<?= $idx + 1 ?>
                                            </td>
                                            <td class="p-2.5">
                                                <input type="text"
                                                       name="criterio_texto[<?= $idx ?>]"
                                                       value="<?= e($crit['criterio'] ?? '') ?>"
                                                       oninput="actualizarCabeceraMatriz(<?= $idx ?>, this.value)"
                                                       required
                                                       class="w-full h-9 px-2.5 rounded border border-slate-300 text-xs text-slate-900 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                            </td>
                                            <td class="p-2.5 col-rubrica-descriptor <?= $subtipoActual === 'Rubrica_Analitica' ? '' : 'hidden' ?>">
                                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-1.5">
                                                    <input type="text" name="nivel_inicio[<?= $idx ?>]"
                                                           value="<?= e($crit['niveles']['inicio'] ?? 'En inicio') ?>"
                                                           placeholder="Nivel Inicio"
                                                           class="px-2 py-1 rounded border border-amber-200 bg-amber-50/40 text-[11px]">
                                                    <input type="text" name="nivel_proceso[<?= $idx ?>]"
                                                           value="<?= e($crit['niveles']['proceso'] ?? 'En proceso') ?>"
                                                           placeholder="Nivel Proceso"
                                                           class="px-2 py-1 rounded border border-blue-200 bg-blue-50/40 text-[11px]">
                                                    <input type="text" name="nivel_logrado[<?= $idx ?>]"
                                                           value="<?= e($crit['niveles']['logrado'] ?? 'Logrado') ?>"
                                                           placeholder="Nivel Logrado"
                                                           class="px-2 py-1 rounded border border-emerald-200 bg-emerald-50/40 text-[11px]">
                                                </div>
                                            </td>
                                            <td class="p-2.5 text-center">
                                                <div class="inline-flex items-center gap-1">
                                                    <input type="number"
                                                           name="criterio_puntaje[<?= $idx ?>]"
                                                           value="<?= (int)($crit['puntaje_maximo'] ?? 0) ?>"
                                                           min="1"
                                                           max="20"
                                                           oninput="recalcularPuntajeVigesimal()"
                                                           class="input-puntaje-criterio w-16 h-9 px-2 rounded border border-slate-300 text-xs font-mono font-bold text-center text-slate-900 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                                                           data-idx="<?= $idx ?>">
                                                    <span class="text-slate-500 font-semibold">pts</span>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Alerta Roja In-Page cuando no suma 20 puntos (Design System Sección 5.3 + HU-10 Escenario 4) -->
                    <div id="alerta-vigesimal-error" class="hidden p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 flex items-center gap-3">
                        <span class="material-symbols-outlined text-red-600 text-xl">error</span>
                        <div class="text-xs">
                            <p class="font-bold">Error en UI-04 (Poka-Yoke Activo):</p>
                            <p id="alerta-vigesimal-msg">El instrumento de evaluación debe totalizar 20 puntos.</p>
                        </div>
                    </div>

                    <!-- 3. Matriz Institucional con Nómina de Estudiantes (HU-10 Escenario 3 y Mockup 14.9) -->
                    <div>
                        <div class="flex items-center justify-between mb-2.5">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800 flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-base text-emerald-600">groups</span>
                                MATRIZ DE CALIFICACIÓN CON NÓMINA DE ESTUDIANTES (FORMATO IESTP)
                            </h3>
                            <span class="text-xs text-slate-500">Interactivo: marque o ingrese puntajes para simular la calificación de aula</span>
                        </div>

                        <div class="overflow-x-auto border border-slate-200 rounded-lg">
                            <table class="w-full text-left border-collapse text-xs">
                                <thead>
                                    <tr class="bg-slate-100 border-b border-slate-200 text-slate-700">
                                        <th class="py-2.5 px-3 w-10 text-center">N°</th>
                                        <th class="py-2.5 px-3 min-w-[210px]">Nombres y Apellidos</th>
                                        <?php foreach ($criterios as $idx => $crit): ?>
                                            <th class="py-2.5 px-3 text-center">
                                                <span class="block font-bold text-blue-700" id="th-crit-title-<?= $idx ?>">
                                                    Criterio <?= $idx + 1 ?> (<?= (int)$crit['puntaje_maximo'] ?> pts)
                                                </span>
                                                <span class="block text-[11px] font-normal text-slate-500 line-clamp-1" id="th-crit-desc-<?= $idx ?>">
                                                    <?= e($crit['criterio']) ?>
                                                </span>
                                            </th>
                                        <?php endforeach; ?>
                                        <th class="py-2.5 px-3 w-28 text-center bg-blue-50 text-blue-900 font-bold">Puntaje Total</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200">
                                    <?php foreach ($nomina as $rIdx => $est): ?>
                                        <tr class="even:bg-slate-50 hover:bg-blue-50/50 transition">
                                            <td class="py-2 px-3 text-center font-mono font-semibold text-slate-600"><?= (int)$est['nro'] ?></td>
                                            <td class="py-2 px-3 font-medium text-slate-900"><?= e($est['apellidos_nombres']) ?></td>
                                            <?php foreach ($criterios as $cIdx => $crit): ?>
                                                <td class="py-2 px-3 text-center">
                                                    <input type="number"
                                                           min="0"
                                                           max="<?= (int)$crit['puntaje_maximo'] ?>"
                                                           placeholder="0 - <?= (int)$crit['puntaje_maximo'] ?>"
                                                           oninput="calcularFilaEstudiante(<?= $rIdx ?>)"
                                                           class="nota-estudiante-<?= $rIdx ?> nota-col-<?= $cIdx ?> w-16 h-8 px-2 rounded border border-slate-300 bg-white text-center font-mono text-xs">
                                                </td>
                                            <?php endforeach; ?>
                                            <td class="py-2 px-3 text-center font-mono font-bold text-slate-900 bg-blue-50/30" id="total-estudiante-<?= $rIdx ?>">
                                                — / 20
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Barra de Validación Inferior (Mockup 14.9: "Total de puntaje máximo: 20 puntos - Cumple con el sistema vigesimal") -->
                    <div id="barra-status-vigesimal"
                         class="px-4 py-3 rounded-lg border flex items-center justify-between bg-emerald-50 border-emerald-200 text-emerald-800 text-xs font-semibold">
                        <span class="flex items-center gap-2">
                            <span id="icono-status-vigesimal" class="material-symbols-outlined text-lg text-emerald-600">check_circle</span>
                            <span id="texto-status-vigesimal">
                                Total de puntaje máximo: <?= $sumaActual ?> puntos — Cumple con el sistema vigesimal
                            </span>
                        </span>
                        <span class="font-mono">Escala Oficial MINEDU (0 - 20)</span>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabla Inferior: Historial de Instrumentos Generados (Mockup 14.9) -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold text-slate-800">Historial de Instrumentos Generados</h2>
                <p class="text-xs text-slate-500">Instrumentos de evaluación vinculados a la unidad didáctica actual</p>
            </div>
            <span class="text-xs text-slate-500">Mostrando <?= count($history) ?> registros (máx. 15 por vista)</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-100 border-b border-slate-200 text-xs font-semibold text-slate-700 uppercase tracking-wider">
                        <th class="py-3 px-4">Código</th>
                        <th class="py-3 px-4">Tipo de Instrumento</th>
                        <th class="py-3 px-4">Versión</th>
                        <th class="py-3 px-4">Puntaje Total</th>
                        <th class="py-3 px-4">Fecha</th>
                        <th class="py-3 px-4">Estado</th>
                        <th class="py-3 px-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    <?php foreach ($history as $item): ?>
                        <tr class="even:bg-slate-50 hover:bg-blue-50 transition">
                            <td class="py-3 px-4 font-mono font-semibold text-slate-900"><?= e($item['codigo_documento']) ?></td>
                            <td class="py-3 px-4 text-slate-700">
                                <?= $item['subtipo_instrumento'] === 'Rubrica_Analitica' ? 'Rúbrica Analítica' : 'Lista de Cotejo' ?>
                            </td>
                            <td class="py-3 px-4 font-mono text-xs"><?= e($item['version']) ?></td>
                            <td class="py-3 px-4 font-mono font-bold text-emerald-700"><?= (int)($item['puntaje_total'] ?? 20) ?> pts</td>
                            <td class="py-3 px-4 text-slate-600"><?= e(date('d/m/Y H:i', strtotime($item['fecha_generacion']))) ?></td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium <?= $item['estado'] === 'Aprobado' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' ?>">
                                    <?= e($item['estado']) ?>
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="<?= url('/docente/evaluacion?sesion_id=' . (int)$selectedSesionId . '&doc_id=' . (int)$item['id']) ?>"
                                       class="px-2.5 py-1 rounded border border-slate-300 bg-white hover:bg-slate-100 text-xs font-medium text-slate-700">
                                        Ver
                                    </a>
                                    <a href="<?= url('/docente/evaluacion/export?doc_id=' . (int)$item['id'] . '&format=pdf') ?>"
                                       target="_blank"
                                       class="px-2.5 py-1 rounded border border-slate-300 bg-white hover:bg-slate-100 text-xs font-medium text-blue-700">
                                        PDF
                                    </a>
                                    <a href="<?= url('/docente/evaluacion/export?doc_id=' . (int)$item['id'] . '&format=csv') ?>"
                                       class="px-2.5 py-1 rounded border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-xs font-medium text-emerald-700">
                                        Excel/CSV
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php else: ?>
    <!-- Estado vacío cuando la unidad aún no tiene instrumento generado -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-10 text-center">
        <div class="w-14 h-14 mx-auto mb-3 rounded-full bg-blue-50 text-blue-700 flex items-center justify-center">
            <span class="material-symbols-outlined text-3xl">rule</span>
        </div>
        <h2 class="text-lg font-semibold text-slate-900">Seleccione una Sesión y haga clic en "Generar Instrumento"</h2>
        <p class="text-sm text-slate-600 max-w-xl mx-auto mt-1">
            El motor RAG extraerá el Indicador de Logro y los Contenidos de la sesión seleccionada para estructurar una Lista de Cotejo o Rúbrica Analítica sobre 20 puntos.
        </p>
    </div>
<?php endif; ?>

<script>
    function seleccionarModoInstrumento(subtipo) {
        document.getElementById('hidden_subtipo_gen').value = subtipo;
        const inputSave = document.getElementById('input_subtipo_save');
        if (inputSave) inputSave.value = subtipo;

        const tabLista = document.getElementById('tab-modo-lista');
        const tabRubrica = document.getElementById('tab-modo-rubrica');
        const colsRubrica = document.querySelectorAll('.col-rubrica-descriptor');
        const tituloPreview = document.getElementById('titulo-instrumento-preview');

        if (subtipo === 'Rubrica_Analitica') {
            if (tabRubrica) tabRubrica.className = 'min-h-[40px] px-5 py-2 rounded-lg text-sm font-semibold flex items-center gap-2 transition bg-blue-700 text-white shadow-sm';
            if (tabLista) tabLista.className = 'min-h-[40px] px-5 py-2 rounded-lg text-sm font-semibold flex items-center gap-2 transition bg-white border border-slate-300 text-slate-700 hover:bg-slate-100';
            colsRubrica.forEach(el => el.classList.remove('hidden'));
            if (tituloPreview) tituloPreview.textContent = 'RÚBRICA ANALÍTICA DE EVALUACIÓN — IESTP Todas las Artes';
        } else {
            if (tabLista) tabLista.className = 'min-h-[40px] px-5 py-2 rounded-lg text-sm font-semibold flex items-center gap-2 transition bg-blue-700 text-white shadow-sm';
            if (tabRubrica) tabRubrica.className = 'min-h-[40px] px-5 py-2 rounded-lg text-sm font-semibold flex items-center gap-2 transition bg-white border border-slate-300 text-slate-700 hover:bg-slate-100';
            colsRubrica.forEach(el => el.classList.add('hidden'));
            if (tituloPreview) tituloPreview.textContent = 'LISTA DE COTEJO DE DESEMPEÑO — IESTP Todas las Artes';
        }

        document.querySelectorAll('input[name="radio_tipo_inst"]').forEach(r => {
            r.checked = (r.value === subtipo);
        });
    }

    function actualizarCabeceraMatriz(idx, texto) {
        const descSpan = document.getElementById('th-crit-desc-' + idx);
        if (descSpan) descSpan.textContent = texto;
    }

    // Recálculo automático vigesimal (20 pts) y Poka-Yoke en tiempo real (HU-10 Escenario 4 y RN-01)
    function recalcularPuntajeVigesimal() {
        let suma = 0;
        document.querySelectorAll('.input-puntaje-criterio').forEach(input => {
            const idx = input.getAttribute('data-idx');
            const val = parseInt(input.value || '0', 10);
            suma += val;

            const thTitle = document.getElementById('th-crit-title-' + idx);
            if (thTitle) {
                thTitle.textContent = `Criterio ${parseInt(idx, 10) + 1} (${val} pts)`;
            }
            document.querySelectorAll('.nota-col-' + idx).forEach(cell => {
                cell.max = val;
                cell.placeholder = `0 - ${val}`;
            });
        });

        const valid = (suma === 20);
        const alertaErr = document.getElementById('alerta-vigesimal-error');
        const alertaMsg = document.getElementById('alerta-vigesimal-msg');
        const barraStatus = document.getElementById('barra-status-vigesimal');
        const iconoStatus = document.getElementById('icono-status-vigesimal');
        const textoStatus = document.getElementById('texto-status-vigesimal');

        if (alertaErr && alertaMsg) {
            alertaErr.classList.toggle('hidden', valid);
            alertaMsg.textContent = `El instrumento de evaluación debe totalizar 20 puntos (Suma actual: ${suma} puntos).`;
        }

        if (barraStatus && iconoStatus && textoStatus) {
            if (valid) {
                barraStatus.className = 'px-4 py-3 rounded-lg border flex items-center justify-between bg-emerald-50 border-emerald-200 text-emerald-800 text-xs font-semibold';
                iconoStatus.textContent = 'check_circle';
                iconoStatus.className = 'material-symbols-outlined text-lg text-emerald-600';
                textoStatus.textContent = 'Total de puntaje máximo: 20 puntos — Cumple con el sistema vigesimal';
            } else {
                barraStatus.className = 'px-4 py-3 rounded-lg border flex items-center justify-between bg-red-50 border-red-200 text-red-700 text-xs font-semibold';
                iconoStatus.textContent = 'error';
                iconoStatus.className = 'material-symbols-outlined text-lg text-red-600';
                textoStatus.textContent = `El instrumento de evaluación debe totalizar 20 puntos (Actual: ${suma} pts)`;
            }
        }

        const btnSave = document.getElementById('btn-save-eval');
        const btnApprove = document.getElementById('btn-approve-eval');
        if (btnSave) btnSave.disabled = !valid;
        if (btnApprove) btnApprove.disabled = !valid;
    }

    function calcularFilaEstudiante(rIdx) {
        let totalEst = 0;
        let hasValue = false;
        document.querySelectorAll('.nota-estudiante-' + rIdx).forEach(inp => {
            if (inp.value !== '') {
                hasValue = true;
                totalEst += parseFloat(inp.value) || 0;
            }
        });
        const cellTotal = document.getElementById('total-estudiante-' + rIdx);
        if (cellTotal) {
            cellTotal.textContent = hasValue ? `${totalEst} / 20` : '— / 20';
            cellTotal.className = hasValue && totalEst >= 13
                ? 'py-2 px-3 text-center font-mono font-bold text-emerald-700 bg-emerald-50/50'
                : (hasValue ? 'py-2 px-3 text-center font-mono font-bold text-red-600 bg-red-50/50' : 'py-2 px-3 text-center font-mono font-bold text-slate-900 bg-blue-50/30');
        }
    }

    function activarSkeletonEval() {
        const loader = document.getElementById('eval-skeleton-loader');
        const ws = document.getElementById('eval-workspace-content');
        if (loader) loader.classList.remove('hidden');
        if (ws) ws.classList.add('opacity-40', 'pointer-events-none');
    }
</script>
