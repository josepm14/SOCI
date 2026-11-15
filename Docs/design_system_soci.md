# Sistema de Orquestación Curricular Inteligente (SOCI)
## Documentación del Design System y Guías UI/UX

**Versión:** 1.0
**Enfoque:** User-Centered Design (UCD) / Material Design 3
**Público Objetivo:** Directivos y docentes de Institutos de Educación Superior Tecnológica Pública (IESTP).

---

## 1. Principios UX (Experiencia de Usuario)

El diseño de SOCI está concebido para mitigar la sobrecarga cognitiva del docente técnico, guiándolo a través de un flujo normativo complejo. Se aplican las siguientes leyes de UX:

*   **Ley de Hick:** Minimizar el tiempo de toma de decisiones. Las interfaces de generación de sílabos (HU-08) y sesiones (HU-09) se dividen en pasos secuenciales con un máximo de 3 a 4 opciones visibles a la vez.
*   **Visibilidad del Estado del Sistema (Nielsen):** Dado que las respuestas del motor RAG (LLM) tienen una latencia estimada de entre 5 y 15 segundos, el sistema SIEMPRE debe proveer retroalimentación visual (Skeletons y Progress Bars) para evitar la incertidumbre.
*   **Poka-Yoke (A prueba de errores):** Controles restrictivos. Los botones de acción crítica (ej. "Aprobar Sesión" o "Exportar") permanecen en estado *disabled* hasta que la validación semántica (Guardrail) haya dado luz verde.

---

## 2. Psicología del Color y Paleta Corporativa

La paleta de colores de SOCI se basa en la psicología del color aplicada a entornos institucionales y educativos, transmitiendo formalidad, confianza y tranquilidad. Los valores hexadecimales están mapeados para integrarse nativamente con **Tailwind CSS**.

### Colores Principales (Brand Colors)
*   **Primary (Azul Institucional - `#1D4ED8` / `blue-700`):** 
    *   *Psicología:* Transmite profesionalismo, confianza, seguridad y rigor académico. 
    *   *Uso:* Barras de navegación, botones de acción principal (Call to Action como "Generar Sílabo"), enlaces activos.
*   **Secondary (Gris Pizarra - `#475569` / `slate-600`):**
    *   *Psicología:* Neutralidad, balance y enfoque. Ayuda a reducir la fatiga visual en sesiones prolongadas.
    *   *Uso:* Textos secundarios, bordes de contenedores, iconos inactivos.

### Colores Semánticos (Feedback y Estado)
*   **Success (Verde Esmeralda - `#059669` / `emerald-600`):**
    *   *Psicología:* Progreso, aprobación, éxito.
    *   *Uso:* Indicadores de validación normativa correcta, notificaciones (Toast) de guardado exitoso, insignias de estado "Aprobado".
*   **Warning (Ámbar/Naranja - `#D97706` / `amber-600`):**
    *   *Psicología:* Precaución, atención requerida sin llegar a la alarma.
    *   *Uso:* Alertas de advertencia (ej. "Descuadre en tiempos pedagógicos"), estado "Borrador", advertencias de reintento del motor IA.
*   **Error (Rojo Carmesí - `#DC2626` / `red-600`):**
    *   *Psicología:* Detención, alerta crítica, peligro.
    *   *Uso:* Mensajes de error del Guardrail ("Alucinación detectada"), eliminación de registros, validaciones de formularios fallidas.

### Colores Neutrales (Fondos y Superficies)
*   **Background (`#F8FAFC` / `slate-50`):** Fondo principal de la aplicación. Un gris casi blanco que reduce el deslumbramiento.
*   **Surface (`#FFFFFF` / `white`):** Para tarjetas (Cards), modales y contenedores de contenido. Crea profundidad mediante sombras (Elevation).
*   **Text Primary (`#0F172A` / `slate-900`):** Máximo contraste para la lectura de documentos académicos.

---

## 3. Tipografía

La tipografía debe asegurar legibilidad en bloques de texto densos (competencias, rúbricas). Nos apegamos a las directrices de legibilidad de Material Design.

*   **Fuente Principal:** `Inter` o `Roboto` (Sans-serif).
*   **Jerarquía:**
    *   **H1 (Títulos de Módulo):** 24px (1.5rem), Font-weight: 600 (Semibold), Color: `slate-900`.
    *   **H2 (Subtítulos/Secciones):** 18px (1.125rem), Font-weight: 600 (Semibold), Color: `slate-800`.
    *   **Body (Texto General):** 14px (0.875rem), Font-weight: 400 (Regular), Color: `slate-700`. Altura de línea (Line-height) de 1.5 para facilitar lectura prolongada.
    *   **Caption (Microcopia/Alertas):** 12px (0.75rem), Font-weight: 400, Color: `slate-500`.

---

## 4. Iconografía

Se implementará la biblioteca **Material Symbols (Outlined)** de Google Fonts.
*   **Estilo:** Lineal (Outlined) para un aspecto limpio, moderno y corporativo. Stroke de 2px.
*   **Adaptabilidad:** Los iconos se escalarán utilizando clases de utilidad (`text-xl`, `text-2xl`) manteniendo la nitidez en cualquier resolución (SVG).
*   **Uso Consistente:**
    *   `school` para Programas de Estudio.
    *   `smart_toy` o `auto_awesome` para acciones ejecutadas por la IA (Generar con IA).
    *   `gavel` o `rule` para validaciones normativas del CNOF.

---

## 5. Componentes de Interfaz (UI Components)

Los componentes están basados en Material Design 3, adaptados a la estética institucional mediante Tailwind CSS.

### 5.1. Botones (Buttons)
Todos los botones deben tener un área táctil mínima de `40px` de altura y esquinas ligeramente redondeadas (`rounded-md`).
*   **Primary Button:** Fondo `blue-700`, texto blanco, sombra ligera (`shadow-sm`). *Hover:* `blue-800`. Utilizado para la acción principal ("Generar Sílabo").
*   **Secondary Button:** Fondo transparente, borde `slate-300`, texto `slate-700`. *Hover:* fondo `slate-100`. Utilizado para acciones secundarias ("Cancelar", "Vista Previa").
*   **Ghost/Text Button:** Sin fondo ni borde, texto `blue-600`. Utilizado para acciones terciarias en tablas ("Editar", "Ver historial").

### 5.2. Ventanas Modales (Dialogs / Modals)
Las ventanas modales capturan el foco del usuario (interrumpiendo el flujo) y oscurecen el fondo (`backdrop-blur-sm bg-slate-900/50`).
*   **Uso en SOCI:** Edición manual de un bloque específico de la Sesión de Aprendizaje (Ej. "Editar Conflicto Cognitivo").
*   **Estructura:**
    *   **Header:** Título claro + Icono de cierre (X) alineado a la derecha.
    *   **Body:** Área de contenido (formulario o editor de texto enriquecido WYSIWYG).
    *   **Footer:** Botones de acción alineados a la derecha ("Cancelar" [Secundario] y "Guardar Cambios" [Primario]).

### 5.3. Alertas y Snackbars (Toast Notifications)
*   **Alertas Modales (In-page Alerts):** Cajas de advertencia permanentes dentro del flujo. *Ejemplo:* Una alerta roja (`bg-red-50 text-red-700 border-red-200`) si la suma de créditos no coincide con las horas.
*   **Snackbars (Notificaciones efímeras):** Pequeños mensajes emergentes en la esquina inferior derecha que desaparecen tras 4 segundos. *Ejemplo:* "Sílabo guardado exitosamente" (Fondo oscuro, texto blanco).

### 5.4. Skeletons (Indicadores de Carga)
En lugar de utilizar los tradicionales "Spinners" circulares giratorios durante la generación de la IA (que causan ansiedad), se usarán **Skeletons** (bloques grises parpadeantes que imitan la forma del documento final). 
*   **Propósito UX:** Reduce la percepción del tiempo de espera (5-15s), dando a entender al docente que el documento "ya se está construyendo" bloque por bloque.

### 5.5. Tablas de Datos (Data Tables)
Utilizadas para mostrar la lista de documentos, carga del CNOF y logs de auditoría.
*   **Diseño:** Filas con franjas sutiles (Zebra-striping `even:bg-slate-50`) para facilitar el seguimiento visual horizontal.
*   **Interacción:** Fila completa iluminada en *hover* (`hover:bg-blue-50`). Paginación obligatoria (máx. 15 registros por vista) para no sobrecargar el DOM.