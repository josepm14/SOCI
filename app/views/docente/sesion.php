<!-- Encabezado Institucional (Mockup 14.8: Módulo de Sesiones de Aprendizaje - HU-09) -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
            <a href="<?= url('/dashboard') ?>" class="hover:text-blue-600">Inicio</a>
            <span>/</span>
            <span>Copilotaje Pedagógico IA</span>
            <span>/</span>
            <span class="text-slate-800 font-medium">Sesiones de Aprendizaje (HU-09)</span>
        </div>
        <h1 class="text-2xl font-semibold text-slate-900 flex items-center gap-2.5">
            <span class="material-symbols-outlined text-blue-700 text-3xl">auto_awesome</span>
            Generación Asistida y Edición Modular de Sesión de Aprendizaje
        </h1>
        <p class="text-sm text-slate-600 mt-0.5">
            Secuencia pedagógica obligatoria (Inicio, Desarrollo, Cierre), regeneración por bloques y validación cronológica exacta.
        </p>
    </div>

    <div class="flex items-center gap-2">
        <a href="<?= url('/docente/silabo?du_id=' . (int)$selectedDuId) ?>"
           class="min-h-[40px] px-3.5 rounded-md bg-white border border-slate-300 text-slate-700 hover:bg-slate-100 text-xs font-semibold flex items-center gap-1.5 transition">
            <span class="material-symbols-outlined text-base text-blue-700">smart_toy</span>
            Ver Sílabo Padre (HU-08)
        </a>
    </div>
</div>

<!-- Alerta de Regla de Negocio RN-02 (Trazabilidad Curricular: Requiere Sílabo Aprobado) -->
<?php if (empty($approvedSilabo)): ?>
    <div class="mb-6 p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 flex items-center justify-between gap-4">
        <div class="flex items-start gap-3">
            <span class="material-symbols-outlined text-amber-600 text-2xl">warning</span>
            <div class="text-sm">
                <p class="font-semibold">Trazabilidad Curricular Requerida (HU-09 RN-02):</p>
                <p class="text-xs mt-0.5">
                    No se puede generar una Sesión de Aprendizaje si previamente no existe un <strong>Sílabo Aprobado (HU-08)</strong> para esta unidad didáctica.
                </p>
            </div>
        </div>
        <a href="<?= url('/docente/silabo?du_id=' . (int)$selectedDuId) ?>"
           class="shrink-0 min-h-[40px] px-4 rounded-md bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold flex items-center gap-1.5 transition">
            <span class="material-symbols-outlined text-base">task_alt</span>
            Ir a Aprobar Sílabo
        </a>
    </div>
<?php endif; ?>

<!-- Barra Superior de Parámetros en 4 Controles (Ley de Hick — Mockup 14.8) -->
<div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 mb-6">
    <form method="POST" action="<?= url('/docente/sesion/generate') ?>" id="form-generate-sesion" onsubmit="activarSkeletonSesion()">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <!-- 1. Unidad Didáctica (y Programa) -->
            <div class="md:col-span-3">
                <label for="sesion_du_id" class="block text-sm font-medium text-slate-700 mb-1">1. Unidad Didáctica</label>
                <select id="sesion_du_id"
                        name="docente_unidad_id"
                        onchange="window.location.href='<?= url('/docente/sesion?du_id=') ?>' + this.value"
                        class="w-full h-10 px-3 py-2 rounded-md border border-slate-300 bg-white text-slate-900 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <?php foreach ($assignedUnits as $u): ?>
                        <option value="<?= (int)$u['docente_unidad_id'] ?>" <?= (int)$u['docente_unidad_id'] === (int)$selectedDuId ? 'selected' : '' ?>>
                            <?= e($u['unidad_nombre']) ?> (<?= e($u['nombre_programa']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- 2. Indicador de Logro Heredado del Sílabo Aprobado (HU-09 RN-02) -->
            <div class="md:col-span-4">
                <label for="sesion_ind_id" class="block text-sm font-medium text-slate-700 mb-1">
                    2. Indicador de Logro (Heredado del Sílabo — RN-02)
                </label>
                <select id="sesion_ind_id"
                        name="indicador_id"
                        class="w-full h-10 px-3 py-2 rounded-md border border-slate-300 bg-white text-slate-900 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <?php foreach ($officialIndicators as $ind): ?>
                        <option value="<?= (int)$ind['id'] ?>" <?= (int)$ind['id'] === (int)$selectedIndId ? 'selected' : '' ?>>
                            <?= e($ind['codigo_indicador']) ?>: <?= e($ind['descripcion']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- 3. Duración Total de la Sesión (ej. 3 horas = 180 min) -->
            <div class="md:col-span-2">
                <label for="select_duracion" class="block text-sm font-medium text-slate-700 mb-1">3. Duración de Sesión</label>
                <?php $durActual = (int)($currentDoc['duracion_minutos'] ?? $sesionData['duracion_minutos'] ?? 180); ?>
                <select id="select_duracion"
                        name="duracion_minutos"
                        class="w-full h-10 px-3 py-2 rounded-md border border-slate-300 bg-white text-slate-900 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <option value="90" <?= $durActual === 90 ? 'selected' : '' ?>>2 horas (90 min)</option>
                    <option value="135" <?= $durActual === 135 ? 'selected' : '' ?>>3 horas pedag. (135 min)</option>
                    <option value="180" <?= $durActual === 180 ? 'selected' : '' ?>>3 horas (180 min)</option>
                    <option value="240" <?= $durActual === 240 ? 'selected' : '' ?>>4 horas (240 min)</option>
                </select>
            </div>

            <!-- 4. Botón Principal: Generar Sesión con IA -->
            <div class="md:col-span-3">
                <button type="submit"
                        <?= empty($approvedSilabo) ? 'disabled title="Requiere Sílabo Aprobado (RN-02)"' : '' ?>
                        class="w-full min-h-[40px] px-4 py-2 rounded-md bg-blue-700 hover:bg-blue-800 text-white font-medium text-sm shadow-sm flex items-center justify-center gap-2 transition disabled:opacity-50 disabled:cursor-not-allowed">
                    <span class="material-symbols-outlined text-lg">auto_awesome</span>
                    <span>Generar Sesión con IA</span>
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Skeleton Loader + Barra de Progreso para Sesión (Nielsen System Status Visibility) -->
<div id="sesion-skeleton-loader" class="hidden bg-white rounded-xl border border-blue-200 shadow-sm p-6 mb-6">
    <div class="flex items-center justify-between mb-3">
        <div class="flex items-center gap-2.5">
            <span class="material-symbols-outlined text-blue-700 animate-spin">autorenew</span>
            <span class="text-sm font-semibold text-slate-800" id="sesion-skeleton-text">
                Estructurando secuencia pedagógica (Inicio, Desarrollo, Cierre) y alineando evaluación vigesimal...
            </span>
        </div>
        <span class="text-xs font-mono text-blue-700 font-semibold">SLA Modular: 5 - 8 s (RN-03)</span>
    </div>
    <div class="w-full bg-slate-100 rounded-full h-2.5 mb-5 overflow-hidden">
        <div id="sesion-progress-bar" class="bg-blue-700 h-2.5 rounded-full transition-all duration-300" style="width: 35%"></div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 animate-pulse">
        <div class="h-44 bg-slate-100 rounded-lg border border-slate-200"></div>
        <div class="h-44 bg-slate-100 rounded-lg border border-slate-200"></div>
        <div class="h-44 bg-slate-100 rounded-lg border border-slate-200"></div>
    </div>
</div>

<?php if (!empty($currentDoc) && !empty($sesionData)): ?>
    <?php
        $momentos = $sesionData['momentos'] ?? [];
        $duracionConfigurada = (int)($currentDoc['duracion_minutos'] ?? $sesionData['duracion_minutos'] ?? 180);
        $minInicio = (int)($momentos['inicio']['minutos'] ?? 30);
        $minDesarrollo = (int)($momentos['desarrollo']['minutos'] ?? 120);
        $minCierre = (int)($momentos['cierre']['minutos'] ?? 30);
    ?>

    <!-- Workspace Principal en 2 Columnas (Mockup 14.8: Panel Izquierdo "Asistente IA" + Panel Principal "Vista de la Sesión") -->
    <div id="sesion-workspace-content" class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8">

        <!-- PANEL IZQUIERDO (3 cols): Asistente IA y Checklist de Secuencia Pedagógica (Mockup 14.8) -->
        <div class="lg:col-span-3 space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
                <div class="flex items-center gap-2 pb-3 mb-4 border-b border-slate-200">
                    <span class="material-symbols-outlined text-blue-700">smart_toy</span>
                    <h2 class="text-base font-semibold text-slate-900">Asistente IA</h2>
                </div>

                <div class="space-y-2.5 text-xs text-slate-700 mb-4">
                    <p class="font-semibold text-slate-800 uppercase tracking-wider text-[11px]">Modo de Operación:</p>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-blue-50/70 border border-blue-200 cursor-pointer">
                        <input type="radio" name="ai_mode_radio" checked class="text-blue-700 focus:ring-blue-500">
                        <span class="font-medium text-blue-900">Regenerar solo un bloque</span>
                    </label>
                    <label class="flex items-center gap-2 p-2 rounded-lg border border-slate-200 cursor-pointer hover:bg-slate-50">
                        <input type="radio" name="ai_mode_radio" onclick="document.getElementById('form-generate-sesion').requestSubmit()" class="text-blue-700 focus:ring-blue-500">
                        <span>Generar sesión completa</span>
                    </label>
                    <label class="flex items-center gap-2 p-2 rounded-lg border border-slate-200 cursor-pointer hover:bg-slate-50">
                        <input type="radio" name="ai_mode_radio" onclick="abrirModalBloque('inicio', 'conflicto_cognitivo', '1. INICIO — Conflicto Cognitivo')" class="text-blue-700 focus:ring-blue-500">
                        <span>Editar manualmente</span>
                    </label>
                </div>

                <!-- Indicador de Latencia Modular (RN-03: 5 - 8 segundos) -->
                <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 mb-4">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 block">Tiempo estimado IA (RN-03)</span>
                    <div class="flex items-center justify-between mt-1">
                        <span class="text-sm font-bold text-blue-700">5 - 8 segundos</span>
                        <span class="text-xs font-mono px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200">
                            Últ.: <?= number_format((float)($currentDoc['latencia_ia_segundos'] ?? 6.2), 1) ?> s
                        </span>
                    </div>
                </div>

                <!-- Checklist de Estructura de la Sesión (Escenario 1) -->
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-2">Estructura de la Sesión</p>
                    <ul class="space-y-2 text-xs">
                        <li class="flex items-center justify-between p-2 rounded bg-emerald-50/60 border border-emerald-200 text-emerald-900">
                            <span class="flex items-center gap-1.5 font-medium">
                                <span class="material-symbols-outlined text-base text-emerald-600">check_circle</span>
                                1. Inicio
                            </span>
                            <span class="font-mono font-semibold" id="side-min-inicio"><?= $minInicio ?> min</span>
                        </li>
                        <li class="flex items-center justify-between p-2 rounded bg-emerald-50/60 border border-emerald-200 text-emerald-900">
                            <span class="flex items-center gap-1.5 font-medium">
                                <span class="material-symbols-outlined text-base text-emerald-600">check_circle</span>
                                2. Desarrollo
                            </span>
                            <span class="font-mono font-semibold" id="side-min-desarrollo"><?= $minDesarrollo ?> min</span>
                        </li>
                        <li class="flex items-center justify-between p-2 rounded bg-emerald-50/60 border border-emerald-200 text-emerald-900">
                            <span class="flex items-center gap-1.5 font-medium">
                                <span class="material-symbols-outlined text-base text-emerald-600">check_circle</span>
                                3. Cierre
                            </span>
                            <span class="font-mono font-semibold" id="side-min-cierre"><?= $minCierre ?> min</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- PANEL PRINCIPAL (9 cols): Vista de la Sesión, Momentos Pedagógicos y Evaluación (Mockup 14.8) -->
        <div class="lg:col-span-9 bg-white rounded-xl border border-slate-200 shadow-sm flex flex-col overflow-hidden">

            <!-- Barra de Pestañas y Estado de la Sesión -->
            <div class="px-6 py-3.5 border-b border-slate-200 bg-slate-50/60 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <button type="button" onclick="switchSesionTab('vista')" id="sesion-tab-btn-vista"
                            class="px-3.5 py-1.5 rounded-md text-xs font-semibold bg-blue-700 text-white">
                        Vista de la Sesión
                    </button>
                    <button type="button" onclick="switchSesionTab('historial')" id="sesion-tab-btn-historial"
                            class="px-3.5 py-1.5 rounded-md text-xs font-semibold bg-white border border-slate-300 text-slate-700 hover:bg-slate-100">
                        Historial (<?= count($history) ?>)
                    </button>
                </div>

                <div class="flex items-center gap-2">
                    <span class="text-xs font-mono px-2.5 py-1 rounded bg-slate-200 text-slate-800 font-semibold">
                        <?= e($currentDoc['codigo_documento']) ?> (<?= e($currentDoc['version']) ?>)
                    </span>
                    <?php if ($currentDoc['estado'] === 'Aprobado'): ?>
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-600 text-white">
                            <span class="material-symbols-outlined text-sm">verified</span> Sesión Aprobada (Sin Marca de Agua)
                        </span>
                    <?php else: ?>
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                            <span class="material-symbols-outlined text-sm">pending</span> Borrador
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- PANEL DE CONTENIDO PRINCIPAL: FORMULARIO INTEGRAL DE LA SESIÓN -->
            <div id="sesion-panel-vista" class="p-6">
                <form method="POST" action="<?= url('/docente/sesion/save') ?>" id="form-save-sesion" class="space-y-6">
                    <input type="hidden" name="documento_id" id="current_sesion_doc_id" value="<?= (int)$currentDoc['id'] ?>">
                    <input type="hidden" name="docente_unidad_id" id="current_sesion_du_id" value="<?= (int)$selectedDuId ?>">
                    <input type="hidden" name="duracion_minutos" id="expected_duracion_minutos" value="<?= $duracionConfigurada ?>">

                    <!-- SECCIÓN I: DATOS GENERALES (Mockup 14.8) -->
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-blue-700 mb-3 flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-base">info</span>
                            I. DATOS GENERALES (TRAZABILIDAD CURRICULAR CNOF)
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
                            <div class="bg-white p-2.5 rounded border border-slate-200">
                                <span class="text-slate-500 block">Programa de Estudios:</span>
                                <strong class="text-slate-900"><?= e($unitContext['nombre_programa']) ?></strong>
                            </div>
                            <div class="bg-white p-2.5 rounded border border-slate-200">
                                <span class="text-slate-500 block">Unidad Didáctica:</span>
                                <strong class="text-slate-900"><?= e($unitContext['unidad_nombre']) ?></strong>
                            </div>
                            <div class="bg-white p-2.5 rounded border border-slate-200">
                                <span class="text-slate-500 block">Duración Configurada:</span>
                                <strong class="text-blue-700"><?= round($duracionConfigurada / 60, 1) ?> horas (<?= $duracionConfigurada ?> min)</strong>
                            </div>
                            <div class="bg-white p-2.5 rounded border border-slate-200">
                                <span class="text-slate-500 block">Sílabo Padre Vinculado:</span>
                                <strong class="text-emerald-700"><?= e($approvedSilabo['codigo_documento'] ?? 'SIL-2025-001') ?> (Aprobado)</strong>
                            </div>
                        </div>
                        <div class="mt-2.5 bg-white p-2.5 rounded border border-slate-200 text-xs">
                            <span class="text-slate-500 font-semibold">Indicador de Logro Heredado (RN-02):</span>
                            <span class="font-mono font-bold text-blue-700 ml-1"><?= e($sesionData['codigo_indicador'] ?? 'IL-01') ?>:</span>
                            <span class="text-slate-800 font-medium"><?= e($sesionData['indicador_logro'] ?? $selectedIndicator['descripcion']) ?></span>
                        </div>
                    </div>

                    <!-- SECCIÓN II: MOMENTOS PEDAGÓGICOS EN 3 TARJETAS PARALELAS (Mockup 14.8 — Escenario 1 y 2) -->
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-blue-700 flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-base">view_column</span>
                                II. MOMENTOS PEDAGÓGICOS (INICIO, DESARROLLO Y CIERRE)
                            </h3>
                            <span class="text-xs text-slate-500">
                                Haga clic en <strong>"Regenerar con IA"</strong> en cualquier subbloque (ej. Conflicto Cognitivo) para reescribirlo sin alterar el resto (Escenario 2).
                            </span>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

                            <!-- TARJETA 1: 1. INICIO -->
                            <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between pb-2.5 mb-3 border-b border-slate-200">
                                        <span class="text-sm font-bold text-slate-900">1. INICIO</span>
                                        <div class="flex items-center gap-1">
                                            <input type="number"
                                                   id="input_min_inicio"
                                                   name="min_inicio"
                                                   value="<?= $minInicio ?>"
                                                   min="5"
                                                   max="240"
                                                   oninput="validarTiemposSesion()"
                                                   class="w-16 h-8 px-2 rounded border border-slate-300 bg-white text-xs font-mono font-bold text-center text-blue-700">
                                            <span class="text-xs font-semibold text-slate-600">min</span>
                                        </div>
                                    </div>

                                    <!-- Subbloque 1.1: Motivación -->
                                    <div class="mb-3 bg-white p-3 rounded-lg border border-slate-200 shadow-sm" id="card-inicio-motivacion">
                                        <div class="flex items-center justify-between mb-1.5">
                                            <span class="text-xs font-bold text-slate-800">• Motivación</span>
                                            <div class="flex items-center gap-1">
                                                <button type="button"
                                                        onclick="regenerarBloqueConIA('inicio', 'motivacion')"
                                                        class="px-2 py-0.5 rounded bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-[11px] font-semibold flex items-center gap-1 transition">
                                                    <span class="material-symbols-outlined text-xs">auto_awesome</span>
                                                    Regenerar con IA
                                                </button>
                                                <button type="button"
                                                        onclick="abrirModalBloque('inicio', 'motivacion', '1. INICIO — Motivación')"
                                                        title="Editar en Modal"
                                                        class="p-1 rounded hover:bg-slate-100 text-slate-600">
                                                    <span class="material-symbols-outlined text-sm">edit</span>
                                                </button>
                                            </div>
                                        </div>
                                        <textarea id="field-inicio-motivacion"
                                                  name="inicio_motivacion"
                                                  rows="3"
                                                  class="w-full text-xs text-slate-700 border border-slate-200 rounded p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"><?= e($momentos['inicio']['motivacion'] ?? '') ?></textarea>
                                    </div>

                                    <!-- Subbloque 1.2: Saberes Previos -->
                                    <div class="mb-3 bg-white p-3 rounded-lg border border-slate-200 shadow-sm" id="card-inicio-saberes_previos">
                                        <div class="flex items-center justify-between mb-1.5">
                                            <span class="text-xs font-bold text-slate-800">• Saberes Previos</span>
                                            <div class="flex items-center gap-1">
                                                <button type="button"
                                                        onclick="regenerarBloqueConIA('inicio', 'saberes_previos')"
                                                        class="px-2 py-0.5 rounded bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-[11px] font-semibold flex items-center gap-1 transition">
                                                    <span class="material-symbols-outlined text-xs">auto_awesome</span>
                                                    Regenerar con IA
                                                </button>
                                                <button type="button"
                                                        onclick="abrirModalBloque('inicio', 'saberes_previos', '1. INICIO — Saberes Previos')"
                                                        title="Editar en Modal"
                                                        class="p-1 rounded hover:bg-slate-100 text-slate-600">
                                                    <span class="material-symbols-outlined text-sm">edit</span>
                                                </button>
                                            </div>
                                        </div>
                                        <textarea id="field-inicio-saberes_previos"
                                                  name="inicio_saberes_previos"
                                                  rows="3"
                                                  class="w-full text-xs text-slate-700 border border-slate-200 rounded p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"><?= e($momentos['inicio']['saberes_previos'] ?? '') ?></textarea>
                                    </div>

                                    <!-- Subbloque 1.3: Conflicto Cognitivo (Destacado para HU-09 Escenario 2) -->
                                    <div class="bg-white p-3 rounded-lg border-2 border-blue-200 shadow-sm" id="card-inicio-conflicto_cognitivo">
                                        <div class="flex items-center justify-between mb-1.5">
                                            <span class="text-xs font-bold text-blue-800">• Conflicto Cognitivo</span>
                                            <div class="flex items-center gap-1">
                                                <button type="button"
                                                        id="btn-regen-conflicto"
                                                        onclick="regenerarBloqueConIA('inicio', 'conflicto_cognitivo')"
                                                        class="px-2 py-0.5 rounded bg-blue-700 hover:bg-blue-800 text-white text-[11px] font-semibold flex items-center gap-1 transition">
                                                    <span class="material-symbols-outlined text-xs">auto_awesome</span>
                                                    Regenerar con IA
                                                </button>
                                                <button type="button"
                                                        onclick="abrirModalBloque('inicio', 'conflicto_cognitivo', '1. INICIO — Conflicto Cognitivo')"
                                                        title="Editar en Modal Enriquecido"
                                                        class="p-1 rounded hover:bg-slate-100 text-blue-700">
                                                    <span class="material-symbols-outlined text-sm">open_in_new</span>
                                                </button>
                                            </div>
                                        </div>
                                        <textarea id="field-inicio-conflicto_cognitivo"
                                                  name="inicio_conflicto_cognitivo"
                                                  rows="3"
                                                  class="w-full text-xs text-slate-700 border border-slate-200 rounded p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"><?= e($momentos['inicio']['conflicto_cognitivo'] ?? '') ?></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- TARJETA 2: 2. DESARROLLO -->
                            <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between pb-2.5 mb-3 border-b border-slate-200">
                                        <span class="text-sm font-bold text-slate-900">2. DESARROLLO</span>
                                        <div class="flex items-center gap-1">
                                            <input type="number"
                                                   id="input_min_desarrollo"
                                                   name="min_desarrollo"
                                                   value="<?= $minDesarrollo ?>"
                                                   min="10"
                                                   max="300"
                                                   oninput="validarTiemposSesion()"
                                                   class="w-16 h-8 px-2 rounded border border-slate-300 bg-white text-xs font-mono font-bold text-center text-blue-700">
                                            <span class="text-xs font-semibold text-slate-600">min</span>
                                        </div>
                                    </div>

                                    <!-- Subbloque 2.1: Construcción del Aprendizaje -->
                                    <div class="mb-3 bg-white p-3 rounded-lg border border-slate-200 shadow-sm" id="card-desarrollo-construccion">
                                        <div class="flex items-center justify-between mb-1.5">
                                            <span class="text-xs font-bold text-slate-800">• Construcción</span>
                                            <div class="flex items-center gap-1">
                                                <button type="button"
                                                        onclick="regenerarBloqueConIA('desarrollo', 'construccion')"
                                                        class="px-2 py-0.5 rounded bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-[11px] font-semibold flex items-center gap-1 transition">
                                                    <span class="material-symbols-outlined text-xs">auto_awesome</span>
                                                    Regenerar con IA
                                                </button>
                                                <button type="button"
                                                        onclick="abrirModalBloque('desarrollo', 'construccion', '2. DESARROLLO — Construcción')"
                                                        class="p-1 rounded hover:bg-slate-100 text-slate-600">
                                                    <span class="material-symbols-outlined text-sm">edit</span>
                                                </button>
                                            </div>
                                        </div>
                                        <textarea id="field-desarrollo-construccion"
                                                  name="desarrollo_construccion"
                                                  rows="5"
                                                  class="w-full text-xs text-slate-700 border border-slate-200 rounded p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"><?= e($momentos['desarrollo']['construccion'] ?? '') ?></textarea>
                                    </div>

                                    <!-- Subbloque 2.2: Aplicación Práctica -->
                                    <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-sm" id="card-desarrollo-aplicacion">
                                        <div class="flex items-center justify-between mb-1.5">
                                            <span class="text-xs font-bold text-slate-800">• Aplicación Práctica</span>
                                            <div class="flex items-center gap-1">
                                                <button type="button"
                                                        onclick="regenerarBloqueConIA('desarrollo', 'aplicacion')"
                                                        class="px-2 py-0.5 rounded bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-[11px] font-semibold flex items-center gap-1 transition">
                                                    <span class="material-symbols-outlined text-xs">auto_awesome</span>
                                                    Regenerar con IA
                                                </button>
                                                <button type="button"
                                                        onclick="abrirModalBloque('desarrollo', 'aplicacion', '2. DESARROLLO — Aplicación Práctica')"
                                                        class="p-1 rounded hover:bg-slate-100 text-slate-600">
                                                    <span class="material-symbols-outlined text-sm">edit</span>
                                                </button>
                                            </div>
                                        </div>
                                        <textarea id="field-desarrollo-aplicacion"
                                                  name="desarrollo_aplicacion"
                                                  rows="5"
                                                  class="w-full text-xs text-slate-700 border border-slate-200 rounded p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"><?= e($momentos['desarrollo']['aplicacion'] ?? '') ?></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- TARJETA 3: 3. CIERRE -->
                            <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between pb-2.5 mb-3 border-b border-slate-200">
                                        <span class="text-sm font-bold text-slate-900">3. CIERRE</span>
                                        <div class="flex items-center gap-1">
                                            <input type="number"
                                                   id="input_min_cierre"
                                                   name="min_cierre"
                                                   value="<?= $minCierre ?>"
                                                   min="5"
                                                   max="240"
                                                   oninput="validarTiemposSesion()"
                                                   class="w-16 h-8 px-2 rounded border border-slate-300 bg-white text-xs font-mono font-bold text-center text-blue-700">
                                            <span class="text-xs font-semibold text-slate-600">min</span>
                                        </div>
                                    </div>

                                    <!-- Subbloque 3.1: Reflexión -->
                                    <div class="mb-3 bg-white p-3 rounded-lg border border-slate-200 shadow-sm" id="card-cierre-reflexion">
                                        <div class="flex items-center justify-between mb-1.5">
                                            <span class="text-xs font-bold text-slate-800">• Reflexión</span>
                                            <div class="flex items-center gap-1">
                                                <button type="button"
                                                        onclick="regenerarBloqueConIA('cierre', 'reflexion')"
                                                        class="px-2 py-0.5 rounded bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-[11px] font-semibold flex items-center gap-1 transition">
                                                    <span class="material-symbols-outlined text-xs">auto_awesome</span>
                                                    Regenerar con IA
                                                </button>
                                                <button type="button"
                                                        onclick="abrirModalBloque('cierre', 'reflexion', '3. CIERRE — Reflexión')"
                                                        class="p-1 rounded hover:bg-slate-100 text-slate-600">
                                                    <span class="material-symbols-outlined text-sm">edit</span>
                                                </button>
                                            </div>
                                        </div>
                                        <textarea id="field-cierre-reflexion"
                                                  name="cierre_reflexion"
                                                  rows="3"
                                                  class="w-full text-xs text-slate-700 border border-slate-200 rounded p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"><?= e($momentos['cierre']['reflexion'] ?? '') ?></textarea>
                                    </div>

                                    <!-- Subbloque 3.2: Evaluación -->
                                    <div class="mb-3 bg-white p-3 rounded-lg border border-slate-200 shadow-sm" id="card-cierre-evaluacion">
                                        <div class="flex items-center justify-between mb-1.5">
                                            <span class="text-xs font-bold text-slate-800">• Evaluación</span>
                                            <div class="flex items-center gap-1">
                                                <button type="button"
                                                        onclick="regenerarBloqueConIA('cierre', 'evaluacion')"
                                                        class="px-2 py-0.5 rounded bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-[11px] font-semibold flex items-center gap-1 transition">
                                                    <span class="material-symbols-outlined text-xs">auto_awesome</span>
                                                    Regenerar con IA
                                                </button>
                                                <button type="button"
                                                        onclick="abrirModalBloque('cierre', 'evaluacion', '3. CIERRE — Evaluación')"
                                                        class="p-1 rounded hover:bg-slate-100 text-slate-600">
                                                    <span class="material-symbols-outlined text-sm">edit</span>
                                                </button>
                                            </div>
                                        </div>
                                        <textarea id="field-cierre-evaluacion"
                                                  name="cierre_evaluacion"
                                                  rows="3"
                                                  class="w-full text-xs text-slate-700 border border-slate-200 rounded p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"><?= e($momentos['cierre']['evaluacion'] ?? '') ?></textarea>
                                    </div>

                                    <!-- Subbloque 3.3: Retroalimentación -->
                                    <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-sm" id="card-cierre-retroalimentacion">
                                        <div class="flex items-center justify-between mb-1.5">
                                            <span class="text-xs font-bold text-slate-800">• Retroalimentación</span>
                                            <div class="flex items-center gap-1">
                                                <button type="button"
                                                        onclick="regenerarBloqueConIA('cierre', 'retroalimentacion')"
                                                        class="px-2 py-0.5 rounded bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-[11px] font-semibold flex items-center gap-1 transition">
                                                    <span class="material-symbols-outlined text-xs">auto_awesome</span>
                                                    Regenerar con IA
                                                </button>
                                                <button type="button"
                                                        onclick="abrirModalBloque('cierre', 'retroalimentacion', '3. CIERRE — Retroalimentación')"
                                                        class="p-1 rounded hover:bg-slate-100 text-slate-600">
                                                    <span class="material-symbols-outlined text-sm">edit</span>
                                                </button>
                                            </div>
                                        </div>
                                        <textarea id="field-cierre-retroalimentacion"
                                                  name="cierre_retroalimentacion"
                                                  rows="3"
                                                  class="w-full text-xs text-slate-700 border border-slate-200 rounded p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"><?= e($momentos['cierre']['retroalimentacion'] ?? '') ?></textarea>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- SECCIÓN III: EVALUACIÓN DE LOS APRENDIZAJES (Mockup 14.8 — HU-09 Escenario 4) -->
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-blue-700 mb-2.5 flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-base">rule</span>
                            III. EVALUACIÓN DE LOS APRENDIZAJES (ALINEADA AL INDICADOR DE LOGRO — ESCENARIO 4)
                        </h3>
                        <div class="overflow-x-auto border border-slate-200 rounded-lg">
                            <table class="w-full text-left border-collapse text-xs">
                                <thead>
                                    <tr class="bg-slate-100 border-b border-slate-200 text-slate-700 uppercase">
                                        <th class="py-2.5 px-3 w-5/12">Criterio de Evaluación (Alineado al Indicador)</th>
                                        <th class="py-2.5 px-3 w-3/12">Técnica</th>
                                        <th class="py-2.5 px-3 w-3/12">Instrumento</th>
                                        <th class="py-2.5 px-3 w-1/12 text-center">Puntaje</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="bg-white">
                                        <td class="p-2.5">
                                            <input type="text"
                                                   name="eval_criterio"
                                                   value="<?= e($sesionData['evaluacion_aprendizaje']['criterio'] ?? $sesionData['indicador_logro'] ?? '') ?>"
                                                   class="w-full h-9 px-2.5 rounded border border-slate-300 text-xs text-slate-900">
                                        </td>
                                        <td class="p-2.5">
                                            <input type="text"
                                                   name="eval_tecnica"
                                                   value="<?= e($sesionData['evaluacion_aprendizaje']['tecnica'] ?? 'Observación Sistemática') ?>"
                                                   class="w-full h-9 px-2.5 rounded border border-slate-300 text-xs text-slate-900">
                                        </td>
                                        <td class="p-2.5">
                                            <input type="text"
                                                   name="eval_instrumento"
                                                   value="<?= e($sesionData['evaluacion_aprendizaje']['instrumento'] ?? 'Lista de Cotejo / Rúbrica Analítica') ?>"
                                                   class="w-full h-9 px-2.5 rounded border border-slate-300 text-xs text-slate-900">
                                        </td>
                                        <td class="p-2.5 text-center font-mono font-bold text-emerald-700">
                                            20 pts
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- BARRA INFERIOR CON VALIDADOR CRONOLÓGICO POKA-YOKE Y EXPORTACIÓN (Mockup 14.8 — Escenario 3 y RN-01) -->
                    <div class="pt-4 border-t border-slate-200 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                        <!-- Indicador de Consistencia Cronológica -->
                        <div id="cronologico-status-box"
                             class="px-4 py-2.5 rounded-lg border flex items-center gap-2.5 text-xs font-semibold bg-emerald-50 border-emerald-200 text-emerald-800">
                            <span id="cronologico-icon" class="material-symbols-outlined text-lg text-emerald-600">check_circle</span>
                            <span id="cronologico-text">
                                Total de tiempo: <?= $minInicio + $minDesarrollo + $minCierre ?> / <?= $duracionConfigurada ?> min — Estructura validada
                            </span>
                        </div>

                        <!-- Botones de Acción y Exportación -->
                        <div class="flex flex-wrap items-center gap-2">
                            <button type="submit"
                                    name="accion"
                                    value="guardar"
                                    id="btn-save-sesion"
                                    class="min-h-[40px] px-4 py-2 rounded-md bg-white border border-slate-300 text-slate-800 hover:bg-slate-100 font-semibold text-xs flex items-center gap-1.5 transition disabled:opacity-50 disabled:cursor-not-allowed">
                                <span class="material-symbols-outlined text-base">save</span>
                                Guardar
                            </button>

                            <a href="<?= url('/docente/sesion/export?doc_id=' . (int)$currentDoc['id'] . '&format=pdf') ?>"
                               target="_blank"
                               class="min-h-[40px] px-3.5 py-2 rounded-md bg-white border border-slate-300 text-slate-700 hover:bg-slate-100 font-semibold text-xs flex items-center gap-1.5 transition">
                                <span class="material-symbols-outlined text-base text-red-600">picture_as_pdf</span>
                                Exportar PDF
                            </a>

                            <a href="<?= url('/docente/sesion/export?doc_id=' . (int)$currentDoc['id'] . '&format=word') ?>"
                               class="min-h-[40px] px-3.5 py-2 rounded-md bg-white border border-slate-300 text-slate-700 hover:bg-slate-100 font-semibold text-xs flex items-center gap-1.5 transition">
                                <span class="material-symbols-outlined text-base text-blue-700">description</span>
                                Exportar Word
                            </a>

                            <button type="submit"
                                    name="accion"
                                    value="aprobar"
                                    id="btn-approve-sesion"
                                    class="min-h-[40px] px-4 py-2 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs shadow-sm flex items-center gap-1.5 transition disabled:opacity-50 disabled:cursor-not-allowed">
                                <span class="material-symbols-outlined text-base">task_alt</span>
                                Aprobar Sesión
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- PANEL DE HISTORIAL DE SESIONES -->
            <div id="sesion-panel-historial" class="hidden p-6">
                <h3 class="text-sm font-semibold text-slate-900 mb-3">Historial de Sesiones Generadas para la Unidad Didáctica</h3>
                <div class="overflow-x-auto border border-slate-200 rounded-lg">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-100 border-b border-slate-200 text-slate-700 uppercase">
                                <th class="py-2.5 px-3">Código</th>
                                <th class="py-2.5 px-3">Versión</th>
                                <th class="py-2.5 px-3">Indicador</th>
                                <th class="py-2.5 px-3">Duración</th>
                                <th class="py-2.5 px-3">Estado</th>
                                <th class="py-2.5 px-3 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            <?php foreach ($history as $item): ?>
                                <tr class="even:bg-slate-50 hover:bg-blue-50 transition">
                                    <td class="py-2.5 px-3 font-mono font-semibold text-slate-900"><?= e($item['codigo_documento']) ?></td>
                                    <td class="py-2.5 px-3 font-mono"><?= e($item['version']) ?></td>
                                    <td class="py-2.5 px-3"><?= e($item['codigo_indicador'] ?? 'IL-01') ?></td>
                                    <td class="py-2.5 px-3"><?= (int)($item['duracion_minutos'] ?? 180) ?> min</td>
                                    <td class="py-2.5 px-3">
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold <?= $item['estado'] === 'Aprobado' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' ?>">
                                            <?= e($item['estado']) ?>
                                        </span>
                                    </td>
                                    <td class="py-2.5 px-3 text-right">
                                        <a href="<?= url('/docente/sesion?du_id=' . (int)$selectedDuId . '&doc_id=' . (int)$item['id']) ?>"
                                           class="px-2.5 py-1 rounded border border-slate-300 bg-white hover:bg-slate-100 font-medium text-blue-700">
                                            Cargar
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
<?php endif; ?>

<!-- Modal MD3 para Edición Enriquecida / Regeneración Modular de un Bloque (Design System Sección 5.4: backdrop-blur-sm bg-slate-900/50) -->
<div id="modal-bloque-sesion" class="hidden fixed inset-0 z-50 backdrop-blur-sm bg-slate-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl border border-slate-200 shadow-2xl max-w-xl w-full overflow-hidden">
        <!-- Header del Modal -->
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-blue-700">edit_square</span>
                <h3 id="modal-bloque-titulo" class="text-base font-semibold text-slate-900">Editar Bloque Pedagógico</h3>
            </div>
            <button type="button" onclick="cerrarModalBloque()" class="text-slate-400 hover:text-slate-700">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <!-- Body del Modal -->
        <div class="p-6 space-y-4">
            <input type="hidden" id="modal-momento">
            <input type="hidden" id="modal-subbloque">

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">
                    Contenido Didáctico del Bloque
                </label>
                <textarea id="modal-textarea"
                          rows="5"
                          class="w-full px-3 py-2 rounded-md border border-slate-300 text-sm text-slate-900 focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea>
            </div>

            <div class="p-3.5 rounded-lg bg-blue-50/70 border border-blue-200 space-y-2">
                <label class="block text-xs font-semibold text-blue-900">
                    Copilotaje Modular IA (Opcional — Ej. "Enfocar en trabajo con clientes reales"):
                </label>
                <div class="flex gap-2">
                    <input type="text"
                           id="modal-instruccion-ia"
                           placeholder="Escriba una indicación específica para regenerar este bloque..."
                           class="flex-1 h-9 px-3 rounded border border-blue-300 bg-white text-xs text-slate-900">
                    <button type="button"
                            onclick="regenerarDesdeModal()"
                            class="px-3.5 h-9 rounded bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold flex items-center gap-1">
                        <span class="material-symbols-outlined text-sm">auto_awesome</span>
                        Regenerar (5-8s)
                    </button>
                </div>
            </div>
        </div>

        <!-- Footer del Modal -->
        <div class="px-6 py-3.5 border-t border-slate-200 bg-slate-50 flex items-center justify-end gap-2">
            <button type="button"
                    onclick="cerrarModalBloque()"
                    class="min-h-[40px] px-4 rounded-md bg-white border border-slate-300 text-slate-700 hover:bg-slate-100 text-xs font-semibold">
                Cancelar
            </button>
            <button type="button"
                    onclick="aplicarCambiosModal()"
                    class="min-h-[40px] px-4 rounded-md bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold">
                Aplicar al Bloque
            </button>
        </div>
    </div>
</div>

<script>
    function switchSesionTab(tab) {
        const pVista = document.getElementById('sesion-panel-vista');
        const pHist = document.getElementById('sesion-panel-historial');
        const bVista = document.getElementById('sesion-tab-btn-vista');
        const bHist = document.getElementById('sesion-tab-btn-historial');
        if (tab === 'historial') {
            pVista?.classList.add('hidden');
            pHist?.classList.remove('hidden');
            bHist.className = 'px-3.5 py-1.5 rounded-md text-xs font-semibold bg-blue-700 text-white';
            bVista.className = 'px-3.5 py-1.5 rounded-md text-xs font-semibold bg-white border border-slate-300 text-slate-700 hover:bg-slate-100';
        } else {
            pHist?.classList.add('hidden');
            pVista?.classList.remove('hidden');
            bVista.className = 'px-3.5 py-1.5 rounded-md text-xs font-semibold bg-blue-700 text-white';
            bHist.className = 'px-3.5 py-1.5 rounded-md text-xs font-semibold bg-white border border-slate-300 text-slate-700 hover:bg-slate-100';
        }
    }

    // Validador Cronológico en Vivo con Poka-Yoke (HU-09 Escenario 3 y RN-01)
    function validarTiemposSesion() {
        const expected = parseInt(document.getElementById('expected_duracion_minutos')?.value || '180', 10);
        const mIni = parseInt(document.getElementById('input_min_inicio')?.value || '0', 10);
        const mDes = parseInt(document.getElementById('input_min_desarrollo')?.value || '0', 10);
        const mCie = parseInt(document.getElementById('input_min_cierre')?.value || '0', 10);

        const total = mIni + mDes + mCie;
        const valid = (total === expected && mIni > 0 && mDes > 0 && mCie > 0);

        const sIni = document.getElementById('side-min-inicio');
        const sDes = document.getElementById('side-min-desarrollo');
        const sCie = document.getElementById('side-min-cierre');
        if (sIni) sIni.textContent = mIni + ' min';
        if (sDes) sDes.textContent = mDes + ' min';
        if (sCie) sCie.textContent = mCie + ' min';

        const box = document.getElementById('cronologico-status-box');
        const icon = document.getElementById('cronologico-icon');
        const text = document.getElementById('cronologico-text');

        if (box && icon && text) {
            if (valid) {
                box.className = 'px-4 py-2.5 rounded-lg border flex items-center gap-2.5 text-xs font-semibold bg-emerald-50 border-emerald-200 text-emerald-800';
                icon.textContent = 'check_circle';
                icon.className = 'material-symbols-outlined text-lg text-emerald-600';
                text.textContent = `Total de tiempo: ${total} / ${expected} min — Estructura validada`;
            } else {
                box.className = 'px-4 py-2.5 rounded-lg border flex items-center gap-2.5 text-xs font-semibold bg-red-50 border-red-200 text-red-700';
                icon.textContent = 'error';
                icon.className = 'material-symbols-outlined text-lg text-red-600';
                text.textContent = `Descuadre de tiempos pedagógicos (${total} min asignados vs ${expected} min requeridos).`;
            }
        }

        const btnSave = document.getElementById('btn-save-sesion');
        const btnApprove = document.getElementById('btn-approve-sesion');
        if (btnSave) btnSave.disabled = !valid;
        if (btnApprove) btnApprove.disabled = !valid;
    }

    // Regeneración Modular de un Bloque vía AJAX con Skeleton Local (HU-09 Escenario 2 y RN-03)
    async function regenerarBloqueConIA(momento, subbloque, instruccion = '') {
        const docId = document.getElementById('current_sesion_doc_id')?.value;
        const duId = document.getElementById('current_sesion_du_id')?.value;
        const field = document.getElementById(`field-${momento}-${subbloque}`);
        const card = document.getElementById(`card-${momento}-${subbloque}`);

        if (!docId || !duId || !field) return;

        card?.classList.add('animate-pulse', 'ring-2', 'ring-blue-400');
        field.disabled = true;

        const formData = new FormData();
        formData.append('documento_id', docId);
        formData.append('docente_unidad_id', duId);
        formData.append('momento', momento);
        formData.append('subbloque', subbloque);
        formData.append('instruccion_docente', instruccion);
        formData.append('ajax', '1');

        try {
            const response = await fetch('<?= url('/docente/sesion/regenerate-block') ?>', {
                method: 'POST',
                body: formData
            });
            const data = await response.json();
            if (data.ok) {
                field.value = data.nuevo_texto;
                const modalField = document.getElementById('modal-textarea');
                if (modalField && !document.getElementById('modal-bloque-sesion').classList.contains('hidden')) {
                    modalField.value = data.nuevo_texto;
                }
            }
        } catch (e) {
            console.error(e);
        } finally {
            card?.classList.remove('animate-pulse', 'ring-2', 'ring-blue-400');
            field.disabled = false;
        }
    }

    function abrirModalBloque(momento, subbloque, titulo) {
        const field = document.getElementById(`field-${momento}-${subbloque}`);
        if (!field) return;
        document.getElementById('modal-momento').value = momento;
        document.getElementById('modal-subbloque').value = subbloque;
        document.getElementById('modal-bloque-titulo').textContent = titulo;
        document.getElementById('modal-textarea').value = field.value;
        document.getElementById('modal-instruccion-ia').value = '';
        document.getElementById('modal-bloque-sesion').classList.remove('hidden');
    }

    function cerrarModalBloque() {
        document.getElementById('modal-bloque-sesion').classList.add('hidden');
    }

    function aplicarCambiosModal() {
        const momento = document.getElementById('modal-momento').value;
        const subbloque = document.getElementById('modal-subbloque').value;
        const field = document.getElementById(`field-${momento}-${subbloque}`);
        if (field) {
            field.value = document.getElementById('modal-textarea').value;
        }
        cerrarModalBloque();
    }

    async function regenerarDesdeModal() {
        const momento = document.getElementById('modal-momento').value;
        const subbloque = document.getElementById('modal-subbloque').value;
        const instruccion = document.getElementById('modal-instruccion-ia').value;
        await regenerarBloqueConIA(momento, subbloque, instruccion);
    }

    function activarSkeletonSesion() {
        const loader = document.getElementById('sesion-skeleton-loader');
        const ws = document.getElementById('sesion-workspace-content');
        if (loader) loader.classList.remove('hidden');
        if (ws) ws.classList.add('opacity-40', 'pointer-events-none');
    }
</script>
