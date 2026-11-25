<!-- Encabezado Institucional del Repositorio Histórico (HU-11) -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
            <a href="<?= url('/dashboard') ?>" class="hover:text-blue-600">Inicio</a>
            <span>/</span>
            <span>Gobernanza y Licenciamiento CBC MINEDU</span>
            <span>/</span>
            <span class="text-slate-800 font-medium">Repositorio Histórico (HU-11)</span>
        </div>
        <h1 class="text-2xl font-semibold text-slate-900 flex items-center gap-2.5">
            <span class="material-symbols-outlined text-blue-700 text-3xl">folder_managed</span>
            Repositorio Histórico Institucional de Sílabos, Sesiones e Instrumentos
        </h1>
        <p class="text-sm text-slate-600 mt-0.5">
            Archivo perenne en formato JSON nativo MySQL 8.0 (RN-02) con protección de solo lectura para semestres cerrados (RN-01).
        </p>
    </div>

    <!-- Control de Cierre de Semestre (Solo Director / Administrador — HU-11 Escenario 3 y RN-01) -->
    <?php if (in_array($user['rol'] ?? '', ['Administrador', 'Director'], true) && !empty($semestres)): ?>
        <?php $semActual = $semestres[0]; ?>
        <form method="POST" action="<?= url('/repositorio/toggle-semestre') ?>" class="flex items-center gap-2">
            <input type="hidden" name="semestre" value="<?= e($semActual['semestre']) ?>">
            <input type="hidden" name="semestre_cerrado" value="<?= (int)$semActual['semestre_cerrado'] === 1 ? 0 : 1 ?>">
            <?php if ((int)$semActual['semestre_cerrado'] === 1): ?>
                <button type="submit"
                        class="min-h-[40px] px-4 rounded-md bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold shadow-sm flex items-center gap-1.5 transition">
                    <span class="material-symbols-outlined text-base">lock_open</span>
                    Reabrir Semestre <?= e($semActual['semestre']) ?> (Actualmente Cerrado)
                </button>
            <?php else: ?>
                <button type="submit"
                        class="min-h-[40px] px-4 rounded-md bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold shadow-sm flex items-center gap-1.5 transition">
                    <span class="material-symbols-outlined text-base">lock</span>
                    Cerrar Semestre <?= e($semActual['semestre']) ?> (Activar Solo Lectura RN-01)
                </button>
            <?php endif; ?>
        </form>
    <?php endif; ?>
</div>

<!-- Barra de Filtros Multicriterio (HU-11 Escenario 1) -->
<div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 mb-6">
    <form method="GET" action="<?= url('/repositorio') ?>" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
        <!-- 1. Semestre Académico -->
        <div class="lg:col-span-2">
            <label for="f_semestre" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Semestre</label>
            <select id="f_semestre" name="semestre" class="w-full h-10 px-3 py-2 rounded-md border border-slate-300 bg-white text-sm text-slate-900">
                <option value="">Todos</option>
                <?php foreach ($semestres as $sem): ?>
                    <option value="<?= e($sem['semestre']) ?>" <?= ($filters['semestre'] ?? '') === $sem['semestre'] ? 'selected' : '' ?>>
                        <?= e($sem['semestre']) ?> <?= (int)$sem['semestre_cerrado'] === 1 ? '(Cerrado)' : '(Activo)' ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- 2. Programa de Estudios -->
        <div class="lg:col-span-3">
            <label for="f_programa" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Programa de Estudios</label>
            <select id="f_programa" name="programa_id" class="w-full h-10 px-3 py-2 rounded-md border border-slate-300 bg-white text-sm text-slate-900">
                <option value="">Todos los Programas</option>
                <?php foreach ($programas as $prog): ?>
                    <option value="<?= (int)$prog['id'] ?>" <?= (int)($filters['programa_id'] ?? 0) === (int)$prog['id'] ? 'selected' : '' ?>>
                        <?= e($prog['nombre_programa']) ?> (<?= e($prog['codigo_cnof']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- 3. Unidad Didáctica -->
        <div class="lg:col-span-3">
            <label for="f_unidad" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Unidad Didáctica</label>
            <select id="f_unidad" name="unidad_id" class="w-full h-10 px-3 py-2 rounded-md border border-slate-300 bg-white text-sm text-slate-900">
                <option value="">Todas las Unidades</option>
                <?php
                    $seenUnits = [];
                    foreach ($unidades as $u):
                        if (isset($seenUnits[$u['unidad_id']])) continue;
                        $seenUnits[$u['unidad_id']] = true;
                ?>
                    <option value="<?= (int)$u['unidad_id'] ?>" <?= (int)($filters['unidad_id'] ?? 0) === (int)$u['unidad_id'] ? 'selected' : '' ?>>
                        <?= e($u['unidad_nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- 4. Tipo de Documento -->
        <div class="lg:col-span-2">
            <label for="f_tipo" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Tipo Documento</label>
            <select id="f_tipo" name="tipo" class="w-full h-10 px-3 py-2 rounded-md border border-slate-300 bg-white text-sm text-slate-900">
                <option value="">Todos</option>
                <option value="Silabo" <?= ($filters['tipo'] ?? '') === 'Silabo' ? 'selected' : '' ?>>Sílabos (HU-08)</option>
                <option value="Sesion" <?= ($filters['tipo'] ?? '') === 'Sesion' ? 'selected' : '' ?>>Sesiones (HU-09)</option>
                <option value="Rubrica" <?= ($filters['tipo'] ?? '') === 'Rubrica' ? 'selected' : '' ?>>Instrumentos (HU-10)</option>
            </select>
        </div>

        <!-- 5. Botones Filtrar / Limpiar -->
        <div class="lg:col-span-2 flex gap-2">
            <button type="submit"
                    class="flex-1 min-h-[40px] px-4 rounded-md bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold shadow-sm flex items-center justify-center gap-1.5 transition">
                <span class="material-symbols-outlined text-base">filter_alt</span>
                Filtrar
            </button>
            <a href="<?= url('/repositorio') ?>"
               title="Limpiar Filtros"
               class="min-h-[40px] px-3 rounded-md bg-white border border-slate-300 text-slate-600 hover:bg-slate-100 flex items-center justify-center transition">
                <span class="material-symbols-outlined text-base">restart_alt</span>
            </a>
        </div>
    </form>
</div>

<!-- Data Table Zebra-Striped del Repositorio Histórico (Design System Sección 5.5: máx. 15 registros por vista) -->
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2">
        <div>
            <h2 class="text-lg font-semibold text-slate-800">Documentos Académicos Almacenados en Repositorio</h2>
            <p class="text-xs text-slate-500">
                <?= ($user['rol'] ?? '') === 'Docente' ? 'Visualizando documentos de sus unidades didácticas asignadas (RN-03)' : 'Visualizando repositorio consolidado institucional IESTP (RN-03)' ?>
            </p>
        </div>
        <span class="text-xs font-semibold px-3 py-1 rounded-full bg-slate-100 text-slate-700 border border-slate-200">
            Total encontrados: <?= (int)$totalItems ?> documentos
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-100 border-b border-slate-200 text-xs font-semibold text-slate-700 uppercase tracking-wider">
                    <th class="py-3 px-4">Código / Versión</th>
                    <th class="py-3 px-4">Tipo de Documento</th>
                    <th class="py-3 px-4">Programa / Unidad Didáctica</th>
                    <th class="py-3 px-4">Semestre</th>
                    <th class="py-3 px-4">Autor / Docente</th>
                    <th class="py-3 px-4">Fecha Generación</th>
                    <th class="py-3 px-4">Estado</th>
                    <th class="py-3 px-4 text-right">Acciones (HU-11)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-sm">
                <?php if (empty($items)): ?>
                    <tr>
                        <td colspan="8" class="py-8 px-4 text-center text-slate-500">
                            No se encontraron documentos académicos con los criterios de filtrado seleccionados.
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($items as $doc): ?>
                    <?php
                        if ($doc['tipo'] === 'Silabo') {
                            $exportPdfUrl = url('/docente/silabo/export?doc_id=' . (int)$doc['id'] . '&format=pdf');
                            $workspaceUrl = url('/docente/silabo?du_id=' . (int)$doc['docente_unidad_id'] . '&doc_id=' . (int)$doc['id']);
                            $badgeTipo = 'Sílabo IA';
                            $iconTipo = 'smart_toy';
                        } elseif ($doc['tipo'] === 'Sesion') {
                            $exportPdfUrl = url('/docente/sesion/export?doc_id=' . (int)$doc['id'] . '&format=pdf');
                            $workspaceUrl = url('/docente/sesion?du_id=' . (int)$doc['docente_unidad_id'] . '&doc_id=' . (int)$doc['id']);
                            $badgeTipo = 'Sesión de Aprendizaje';
                            $iconTipo = 'auto_awesome';
                        } else {
                            $exportPdfUrl = url('/docente/evaluacion/export?doc_id=' . (int)$doc['id'] . '&format=pdf');
                            $workspaceUrl = url('/docente/evaluacion?doc_id=' . (int)$doc['id']);
                            $badgeTipo = ($doc['subtipo_instrumento'] === 'Rubrica_Analitica') ? 'Rúbrica Analítica (20 pts)' : 'Lista de Cotejo (20 pts)';
                            $iconTipo = 'rule';
                        }
                    ?>
                    <tr class="even:bg-slate-50 hover:bg-blue-50 transition">
                        <td class="py-3 px-4">
                            <span class="font-mono font-bold text-slate-900 block"><?= e($doc['codigo_documento']) ?></span>
                            <span class="font-mono text-xs text-slate-500">Versión <?= e($doc['version']) ?></span>
                        </td>
                        <td class="py-3 px-4">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                <span class="material-symbols-outlined text-sm"><?= $iconTipo ?></span>
                                <?= e($badgeTipo) ?>
                            </span>
                        </td>
                        <td class="py-3 px-4">
                            <span class="font-semibold text-slate-900 block"><?= e($doc['unidad_nombre']) ?></span>
                            <span class="text-xs text-slate-500"><?= e($doc['nombre_programa']) ?> (<?= e($doc['codigo_cnof']) ?>)</span>
                        </td>
                        <td class="py-3 px-4">
                            <span class="font-medium text-slate-800"><?= e($doc['semestre']) ?></span>
                            <?php if (!empty($doc['es_solo_lectura'])): ?>
                                <span class="block text-[10px] font-semibold text-amber-700 flex items-center gap-0.5 mt-0.5">
                                    <span class="material-symbols-outlined text-xs">lock</span> Solo Lectura (RN-01)
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="py-3 px-4 text-slate-700 text-xs font-medium"><?= e($doc['docente_nombre']) ?></td>
                        <td class="py-3 px-4 text-slate-600 text-xs"><?= e(date('d/m/Y H:i', strtotime($doc['fecha_generacion']))) ?></td>
                        <td class="py-3 px-4">
                            <?php if ($doc['estado'] === 'Aprobado'): ?>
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
                            <div class="inline-flex items-center gap-1.5">
                                <!-- Botón Ver en Modal de Vista Previa JSON (HU-11 Escenario 2) -->
                                <button type="button"
                                        onclick='abrirModalPreviewRepositorio(<?= json_encode([
                                            "codigo"      => $doc["codigo_documento"],
                                            "version"     => $doc["version"],
                                            "tipo"        => $badgeTipo,
                                            "unidad"      => $doc["unidad_nombre"],
                                            "programa"    => $doc["nombre_programa"],
                                            "semestre"    => $doc["semestre"],
                                            "docente"     => $doc["docente_nombre"],
                                            "estado"      => $doc["estado"],
                                            "soloLectura" => $doc["es_solo_lectura"],
                                            "pdfUrl"      => $exportPdfUrl,
                                            "resumen"     => $doc["contenido_decoded"]
                                        ], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'
                                        class="px-2.5 py-1.5 rounded border border-slate-300 bg-white hover:bg-slate-100 text-xs font-semibold text-slate-700 flex items-center gap-1">
                                    <span class="material-symbols-outlined text-sm">visibility</span>
                                    Ver
                                </button>

                                <!-- Botón Descargar PDF Normado (HU-11 Escenario 2) -->
                                <a href="<?= $exportPdfUrl ?>"
                                   target="_blank"
                                   class="px-2.5 py-1.5 rounded border border-blue-200 bg-blue-50 hover:bg-blue-100 text-xs font-semibold text-blue-700 flex items-center gap-1">
                                    <span class="material-symbols-outlined text-sm">picture_as_pdf</span>
                                    Descargar PDF
                                </a>

                                <!-- Botón Abrir en Workspace (Bloquea edición si semestre está cerrado — Escenario 3 y RN-01) -->
                                <?php if (empty($doc['es_solo_lectura'])): ?>
                                    <a href="<?= $workspaceUrl ?>"
                                       title="Abrir en Workspace"
                                       class="px-2.5 py-1.5 rounded border border-slate-300 bg-white hover:bg-slate-100 text-xs font-medium text-slate-700">
                                        Editar
                                    </a>
                                <?php else: ?>
                                    <span title="Semestre Cerrado: Edición Deshabilitada (RN-01)"
                                          class="px-2.5 py-1.5 rounded border border-slate-200 bg-slate-100 text-xs font-medium text-slate-400 cursor-not-allowed">
                                        Bloqueado
                                    </span>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Paginación (Design System Sección 5.5: máx. 15 registros por página) -->
    <?php if ($totalPages > 1): ?>
        <div class="px-6 py-4 border-t border-slate-200 bg-slate-50 flex items-center justify-between text-xs">
            <span class="text-slate-600">Página <?= (int)$currentPage ?> de <?= (int)$totalPages ?></span>
            <div class="flex gap-1">
                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                    <a href="<?= url('/repositorio?' . http_build_query(array_merge($filters, ['page' => $p]))) ?>"
                       class="px-3 py-1.5 rounded border <?= $p === (int)$currentPage ? 'bg-blue-700 text-white border-blue-700 font-bold' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-100' ?>">
                        <?= $p ?>
                    </a>
                <?php endfor; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Modal MD3 de Vista Previa Rápida del Documento Histórico (Design System Sección 5.4: backdrop-blur-sm bg-slate-900/50) -->
<div id="modal-repo-preview" class="hidden fixed inset-0 z-50 backdrop-blur-sm bg-slate-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl border border-slate-200 shadow-2xl max-w-2xl w-full overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-blue-700">description</span>
                <h3 id="repo-modal-title" class="text-base font-semibold text-slate-900">Vista Previa del Documento</h3>
            </div>
            <button type="button" onclick="cerrarModalPreviewRepositorio()" class="text-slate-400 hover:text-slate-700">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <div class="p-6 space-y-4 max-h-[70vh] overflow-y-auto text-xs">
            <div id="repo-modal-readonly-banner" class="hidden p-3 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 font-semibold flex items-center gap-2">
                <span class="material-symbols-outlined text-amber-600 text-base">lock</span>
                <span>Protección RN-01 Activa: Semestre concluido/cerrado. Documento en modo estricto de Solo Lectura.</span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 p-3.5 rounded-lg bg-slate-50 border border-slate-200">
                <div>
                    <span class="text-slate-500 block">Tipo:</span>
                    <strong id="repo-modal-tipo" class="text-slate-900"></strong>
                </div>
                <div>
                    <span class="text-slate-500 block">Unidad Didáctica:</span>
                    <strong id="repo-modal-unidad" class="text-slate-900"></strong>
                </div>
                <div>
                    <span class="text-slate-500 block">Semestre / Estado:</span>
                    <strong id="repo-modal-semestre" class="text-blue-700"></strong>
                </div>
            </div>

            <div>
                <span class="font-semibold uppercase tracking-wider text-slate-500 block mb-1.5">
                    Estructura JSON Nativa Almacenada en MySQL 8.0 (`contenido_json` — RN-02):
                </span>
                <pre id="repo-modal-json" class="p-4 rounded-lg bg-slate-900 text-emerald-400 font-mono text-[11px] overflow-x-auto max-h-72"></pre>
            </div>
        </div>

        <div class="px-6 py-3.5 border-t border-slate-200 bg-slate-50 flex items-center justify-end gap-2">
            <button type="button"
                    onclick="cerrarModalPreviewRepositorio()"
                    class="min-h-[40px] px-4 rounded-md bg-white border border-slate-300 text-slate-700 hover:bg-slate-100 text-xs font-semibold">
                Cerrar
            </button>
            <a id="repo-modal-pdf-link"
               href="#"
               target="_blank"
               class="min-h-[40px] px-4 rounded-md bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold flex items-center gap-1.5">
                <span class="material-symbols-outlined text-sm">picture_as_pdf</span>
                Abrir / Descargar Plantilla Institucional PDF
            </a>
        </div>
    </div>
</div>

<script>
    function abrirModalPreviewRepositorio(data) {
        document.getElementById('repo-modal-title').textContent = `${data.codigo} (${data.version}) — ${data.unidad}`;
        document.getElementById('repo-modal-tipo').textContent = data.tipo;
        document.getElementById('repo-modal-unidad').textContent = `${data.unidad} (${data.programa})`;
        document.getElementById('repo-modal-semestre').textContent = `${data.semestre} — ${data.estado}`;
        document.getElementById('repo-modal-json').textContent = JSON.stringify(data.resumen, null, 2);
        document.getElementById('repo-modal-pdf-link').href = data.pdfUrl;

        const banner = document.getElementById('repo-modal-readonly-banner');
        if (banner) {
            banner.classList.toggle('hidden', !data.soloLectura);
        }

        document.getElementById('modal-repo-preview').classList.remove('hidden');
    }

    function cerrarModalPreviewRepositorio() {
        document.getElementById('modal-repo-preview').classList.add('hidden');
    }
</script>
