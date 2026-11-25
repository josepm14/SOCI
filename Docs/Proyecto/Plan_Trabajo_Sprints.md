# Plan de Trabajo e Implementación por Sprints — Plataforma SOCI (Verificado con HU-01 a HU-11, Design System y Docker)

> **Proyecto:** Sistema de Orquestación Curricular Inteligente (SOCI)  
> **Documentos Base:**  
> - [PA2_Pinares_Mejia_Jose_Eriberto_v0.3.pdf](file:///c:/xampp/htdocs/SOCI/Docs/Proyecto/PA2_Pinares_Mejia_Jose_Eriberto_v0.3.pdf)  
> - Historias de Usuario: [HU-01.md](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-01.md) a [HU-11.md](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-11.md)  
> - Design System Oficial: [design_system_soci.md](file:///c:/xampp/htdocs/SOCI/Docs/design_system_soci.md) (UCD / Material Design 3 + Tailwind CSS)  
> **Modalidad de Ejecución:** Iterativa **Sprint por Sprint** con pruebas en contenedor Docker al cierre de cada hito  
> **Entorno Principal de Ejecución y Pruebas:** **Docker Compose** (`php:8.2-apache` + `mysql:8.0` en `http://localhost:8080`) + compatibilidad con XAMPP

---

## 1. Especificaciones del Design System y Guías UI/UX ([design_system_soci.md](file:///c:/xampp/htdocs/SOCI/Docs/design_system_soci.md))

Todas las vistas y componentes que se construirán en los 4 Sprints cumplirán estrictamente con la guía oficial de diseño:

### 1.1. Principios UX Obligatorios
- **Ley de Hick:** Reducir el tiempo de toma de decisiones dividiendo los flujos de generación de Sílabos (`HU-08`) y Sesiones (`HU-09`) en pasos secuenciales con un **máximo de 3 a 4 opciones visibles a la vez**.
- **Visibilidad del Estado del Sistema (Nielsen):** Durante las llamadas al motor RAG (latencia de `5 a 15 segundos`), queda prohibido usar spinners circulares simples; se implementarán obligatoriamente **Skeletons** (`animate-pulse` imitando la forma del documento final) y **Progress Bars**.
- **Poka-Yoke (A prueba de errores):** Los botones de acción crítica (`"Guardar"`, `"Aprobar Sesión"`, `"Exportar"`) permanecen en estado `disabled` hasta que el Guardrail semántico y matemático valide el contenido.

### 1.2. Tokens de Color (Tailwind CSS), Tipografía e Iconografía
| Categoría | Token / Elemento | Especificación Tailwind / Hexadecimal | Uso en la Plataforma SOCI |
| :--- | :--- | :--- | :--- |
| **Color Primario** | **Primary (Azul Institucional)** | `#1D4ED8` (`bg-blue-700`, `hover:bg-blue-800`) | Navegación activa, enlaces y botones CTA principales (*"Generar Sílabo"*). |
| **Color Secundario** | **Secondary (Gris Pizarra)** | `#475569` (`text-slate-600`, `border-slate-300`) | Textos secundarios, bordes de contenedores e iconos inactivos. |
| **Semántico Éxito** | **Success (Verde Esmeralda)** | `#059669` (`emerald-600`) | Validación normativa CNOF exitosa, Toast de éxito, badge `"Aprobado"`. |
| **Semántico Alerta** | **Warning (Ámbar/Naranja)** | `#D97706` (`amber-600`) | Advertencias (*"Descuadre de tiempos pedagógicos"*), badge `"Borrador"`, reintentos IA. |
| **Semántico Error** | **Error (Rojo Carmesí)** | `#DC2626` (`red-600`, caja `bg-red-50 text-red-700 border-red-200`) | Alertas del Guardrail (*"Alucinación detectada"*), descuadre de créditos/horas, errores de formulario. |
| **Superficies** | **Background / Surface / Text** | Fondo `#F8FAFC` (`bg-slate-50`), Tarjetas `#FFFFFF` (`bg-white shadow`), Texto `#0F172A` (`text-slate-900`) | Contraste óptimo y reducción de fatiga visual en lectura prolongada. |
| **Tipografía** | **Google Fonts: `Inter` / `Roboto`** | • **H1:** `24px` (`text-2xl font-semibold text-slate-900`)<br>• **H2:** `18px` (`text-lg font-semibold text-slate-800`)<br>• **Body:** `14px` (`text-sm font-normal text-slate-700 leading-normal`)<br>• **Caption:** `12px` (`text-xs font-normal text-slate-500`) | Jerarquía tipográfica legible para tablas curriculares, competencias y rúbricas. |
| **Iconografía** | **Material Symbols Outlined** | Google Fonts (`stroke 2px`, `text-xl`, `text-2xl`) | Uso semántico consistente: `school` (Programas de Estudio), `smart_toy` / `auto_awesome` (Acciones IA), `gavel` / `rule` (Validaciones normativas CNOF). |

### 1.3. Estándar de Componentes UI (Material Design 3 + Tailwind CSS)
1. **Botones (`min-h-[40px] rounded-md`):**
   - *Primary:* `bg-blue-700 hover:bg-blue-800 text-white shadow-sm`
   - *Secondary:* `bg-transparent border border-slate-300 text-slate-700 hover:bg-slate-100`
   - *Ghost/Text:* `text-blue-600 hover:underline` (acciones terciarias en tablas: *"Editar"*, *"Ver historial"*).
2. **Ventanas Modales (Dialogs):** Overlay con desenfoque `backdrop-blur-sm bg-slate-900/50`, estructuradas en **Header** (Título + botón `X`), **Body** (formulario o editor enriquecido WYSIWYG, ej. *"Editar Conflicto Cognitivo"*) y **Footer** (`"Cancelar"` [Secundario] y `"Guardar Cambios"` [Primario]).
3. **Alertas In-page y Snackbars (Toast Notifications):**
   - *In-page Alerts:* Cajas persistentes dentro del flujo (`bg-red-50 text-red-700 border border-red-200`).
   - *Snackbars:* Notificaciones flotantes en la esquina inferior derecha (fondo oscuro, texto blanco) con auto-cierre a los **4 segundos** (ej. *"Sílabo guardado exitosamente"*).
4. **Skeletons de Carga IA:** Bloques grises parpadeantes (`animate-pulse`) que replican la maquetación del documento mientras el LLM responde (`5–15s`).
5. **Tablas de Datos (Data Tables):** Filas con *Zebra-striping* (`even:bg-slate-50`), resaltado de fila en *hover* (`hover:bg-blue-50`) y **paginación obligatoria de máximo 15 registros por vista**.

---

## 2. Matriz de Verificación y Trazabilidad Completa (`HU-01` a `HU-11`)

| ID | Archivo HU | Rol | Escenarios BDD Cubiertos | Reglas de Negocio (`RN`) Verificadas | Diseño UI / Mockup + Design System | Sprint / Tarea |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **HU-01** | [HU-01.md](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-01.md) | Todos (`Admin`, `Director`, `Docente`) | • **E1:** Login exitoso y redirección por rol.<br>• **E2:** Validación formato correo (*"Correo no autorizado."*).<br>• **E3:** Rechazo por clave inválida o inactivo (`estado=0`) + log.<br>• **E4:** Restricción de rutas por Middleware RBAC. | • **RN-01:** Usuario e institución activos (`estado=1`).<br>• **RN-02:** Clave mín. 8 caracteres + **Bcrypt**.<br>• **RN-03:** Email `UNIQUE` + Regex dominio institucional.<br>• **RN-04:** Sentencias preparadas PDO anti-SQLi/XSS. | **UI 14.1 (UI-01):** Tarjeta `bg-white` 2 paneles, fuente `Inter`, botón primario `blue-700` (`min-h-[40px]`), alerta `red-600`, Material Symbols. | **Sprint 1**<br>`T1.2` (5 SP) |
| **HU-02** | [HU-02.md](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-02.md) | `Administrador` | • **E1:** Registro automático en `Auditoria_Logs` (IP, usuario, acción, detalle, módulo, timestamp).<br>• **E2:** Consulta y filtrado por fechas, usuario y acción.<br>• **E3:** Exportación de bitácora (CSV/PDF).<br>• **E4:** Bloqueo total de `UPDATE`/`DELETE` en logs. | • **RN-01:** Bitácora inmutable (*append-only*).<br>• **RN-02:** Acceso restringido al Administrador.<br>• **RN-03:** Trazabilidad ISO/IEC 25010 (`usuario_id`, `ip_address`, `timestamp`). | **UI 14.2:** Data Table con `even:bg-slate-50`, `hover:bg-blue-50`, **paginación máx. 15 registros**, botón *"Exportar Bitácora"* y aviso de inmutabilidad. | **Sprint 1**<br>`T1.3` (3 SP) |
| **HU-03** | [HU-03.md](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-03.md) | `Administrador` | • **E1:** Backup SQL automático programado (Domingos `02:00 AM`) + log en auditoría.<br>• **E2:** Listado y descarga de archivos `.sql` por el Admin.<br>• **E3:** Generación manual de backup bajo demanda. | • **RN-01:** Frecuencia semanal a las `02:00 AM`.<br>• **RN-02:** Exclusivo para el rol `Administrador`.<br>• **RN-03:** Respaldo íntegro de `soci_db` en `utf8mb4_unicode_ci`. | **Vista Config > Backups:** Data Table Zebra-striped (máx. 15 filas), Snackbar de confirmación (4s) y botón primario *"Generar Backup Manual"*. | **Sprint 1**<br>`T1.3` (2 SP) |
| **HU-04** | [HU-04.md](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-04.md) | `Administrador` | • **E1:** Alta de IESTP (`nombre`, `ruc` 11 dígitos, `suscripcion_fin`).<br>• **E2:** Control y renovación de fecha de vigencia.<br>• **E3:** Bloqueo automático a docentes/directores si la suscripción venció. | • **RN-01:** Suscripción vencida (`suscripcion_fin < HOY` o `estado=0`) bloquea acceso.<br>• **RN-02:** RUC único de 11 dígitos.<br>• **RN-03:** Aislamiento Multi-Institución (*Multi-Tenant*) por `institucion_id`. | **Vista Instituciones B2B:** Modal con `backdrop-blur-sm bg-slate-900/50`, badges semánticos (`emerald-600` Vigente, `amber-600` Por vencer, `red-600` Vencida). | **Sprint 2**<br>`T2.1` (3 SP) |
| **HU-05** | [HU-05.md](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-05.md) | `Administrador` | • **E1:** Creación y edición de registros base (Usuarios, Instituciones, Roles, Programas).<br>• **E2:** Baja lógica (**Soft Delete** `estado=0`) preservando historial.<br>• **E3:** Búsqueda y filtrado dinámico en tablas CRUD. | • **RN-01:** Prohibido `DELETE` en cascada si hay historial ligado (**Soft Delete**).<br>• **RN-02:** Sanitización global PDO anti-SQLi y XSS.<br>• **RN-03:** Integridad referencial 3FN (`institucion_id`, `rol_id`). | **Vistas CRUD Admin:** Data Tables con Zebra-striping (`even:bg-slate-50`), paginación de 15 registros, botones Ghost `text-blue-600` y modales MD3. | **Sprint 2**<br>`T2.1` (2 SP) |
| **HU-06** | [HU-06.md](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-06.md) | `Director` | • **E1:** Carga masiva estructurada (`.csv`/`.json`/`.xlsx`) del plan de estudios CNOF.<br>• **E2:** Rechazo de esquema inválido (*"Estructura de archivo inválida."*).<br>• **E3:** Registro/consulta por formulario individual.<br>• **E4:** Modo solo lectura de datos CNOF para el docente. | • **RN-01:** Datos CNOF inmutables para docentes y motor IA.<br>• **RN-02:** `codigo_cnof` único alineado a RVM N.° 049-2022-MINEDU.<br>• **RN-03:** Validación `UI-02` de esquema y tamaño máx. 10 MB. | **UI 14.3 (UI-02):** Iconos `school` y `gavel`, zona *Drag & Drop*, alerta `bg-red-50` ante error de esquema y Data Table *"Historial de Cargas"* (máx. 15 filas). | **Sprint 2**<br>`T2.2` (5 SP) |
| **HU-07** | [HU-07.md](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-07.md) | `Director` | • **E1:** Vinculación `Docente -> Unidad Didáctica` y semestre en `Docente_Unidad`.<br>• **E2:** Visibilidad restringida en selectores del docente.<br>• **E3:** Modificación o eliminación de asignaciones sin documentos aprobados. | • **RN-01:** Docente solo visualiza y opera sobre lo asignado.<br>• **RN-02:** Solo docentes activos de la misma institución.<br>• **RN-03:** No duplicar `usuario_id + unidad_id + semestre`. | **UI 14.4:** 2 paneles en `bg-white`, Data Table con `hover:bg-blue-50`, chips azules de U.D. asignadas y Snackbar de confirmación (4s). | **Sprint 2**<br>`T2.3` (3 SP) |
| **HU-08** | [HU-08.md](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-08.md) | `Docente` | • **E1:** Estructura obligatoria IESTP (Sumilla, Capacidad, Indicadores, Competencias Transversales, 18 semanas [16+2 EFSRT] y Evaluación EP/ET/EF/PC).<br>• **E2:** Modo *"Edición Manual"* y guardado.<br>• **E3:** Filtro Antialucinación (Guardrail) con auto-reintento.<br>• **E4:** Exportación PDF/Word institucional. | • **RN-01:** Inmutabilidad de CNOF (Unidad de Competencia, Créditos y Horas en solo lectura).<br>• **RN-02:** Latencia máxima `<= 15 segundos`.<br>• **RN-03:** Restricción a U.D. asignadas.<br>• **RN-04:** Horas teóricas + prácticas == créditos (*"Los créditos no coinciden con las horas programadas."*). | **UI 14.5/14.6 (UI-03):** **Ley de Hick** (3-4 selectores), icono `auto_awesome`, **Skeletons de carga (5-15s)**, alerta `bg-red-50` en descuadre de créditos y botón *Poka-Yoke* (`disabled`). | **Sprint 3**<br>`T3.1`, `T3.2`, `T3.3` (8 SP) |
| **HU-09** | [HU-09.md](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-09.md) | `Docente` | • **E1:** Secuencia pedagógica obligatoria: **Inicio** (Motivación, Saberes Previos, Conflicto cognitivo), **Desarrollo** (Construcción, Aplicación) y **Cierre** (Reflexión, Evaluación, Retroalimentación).<br>• **E2:** Regeneración modular por bloque con IA.<br>• **E3:** Validación cronológica (*"Descuadre de tiempos pedagógicos."*).<br>• **E4:** Alineamiento de Evaluación (Criterio, Técnica, Instrumento). | • **RN-01:** Suma de minutos (`Inicio + Desarrollo + Cierre`) == duración total (ej. `180 min`); si no cuadra, deshabilita *"Guardar"*.<br>• **RN-02:** Exige Sílabo Aprobado previo (`HU-08`) y hereda su Indicador de Logro.<br>• **RN-03:** Latencia modular de bloque `5 a 8 segundos`.<br>• **RN-04:** Exportación con marca de agua *"Borrador"* hasta hacer clic en *"Aprobar Sesión"*. | **UI 14.8 (UI-03):** **Skeletons** por bloque (`5-8s`), **Modal WYSIWYG** (`backdrop-blur-sm`) para editar bloques (ej. Conflicto Cognitivo), alerta `amber-600` / `red-600` en descuadre de minutos y botón *Poka-Yoke*. | **Sprint 3**<br>`T3.1`, `T3.2`, `T3.3` (13 SP) |
| **HU-10** | [HU-10.md](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-10.md) | `Docente` | • **E1:** Alineamiento estricto con Indicador y Contenidos de la Sesión.<br>• **E2:** Selector de tipo: *"Lista de Cotejo"* (Sí/No) o *"Rúbrica Analítica"* (Inicio, Proceso, Logrado).<br>• **E3:** Matriz con encabezado IESTP, criterios dinámicos, Puntaje Total y filas de *"Nombres y Apellidos"*.<br>• **E4:** Edición directa en tabla y recálculo vigesimal. | • **RN-01:** Suma de puntajes máximos == **20 puntos** (*"El instrumento de evaluación debe totalizar 20 puntos."*).<br>• **RN-02:** Anti-alucinación CNOF/Sesión.<br>• **RN-03:** Exportación en **PDF** (impresión y firma) y **Excel / CSV** (registro digital de notas). | **UI 14.9 (UI-04):** **Skeletons** al generar matriz, Data Table editable con Zebra-striping, badge `emerald-600` cuando suma 20 pts o alerta `bg-red-50` si no cuadra. | **Sprint 4**<br>`T4.1`, `T4.2` (10 SP) |
| **HU-11** | [HU-11.md](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-11.md) | `Docente` / `Director` | • **E1:** Listado y filtrado de documentos por semestre, U.D. y tipo (`Silabo`, `Sesion`, `Rubrica`).<br>• **E2:** Visualización en pantalla y descarga en PDF desde `contenido_json`.<br>• **E3:** Protección de solo lectura para semestres cerrados. | • **RN-01:** Semestres cerrados (`semestre_cerrado=1`) estrictamente de **solo lectura**.<br>• **RN-02:** Persistencia en columna `JSON` nativa de MySQL 8.0.<br>• **RN-03:** Docente ve sus cursos asignados; Director consulta el consolidado de su IESTP. | **Vista Repositorio Histórico:** Data Table con `even:bg-slate-50`, `hover:bg-blue-50`, paginación de 15 registros, modal de vista previa y badges semánticos (`emerald-600` Aprobado / `amber-600` Borrador). | **Sprint 4**<br>`T4.3` (5 SP) |

---

## 3. Arquitectura de Contenedores Docker para Desarrollo y Pruebas

```mermaid
flowchart LR
    Browser["Navegador Web / Pruebas\nhttp://localhost:8080"] -->|"Puerto 8080:80"| Web["Contenedor: soci_web\n(php:8.2-apache + pdo_mysql + rewrite)\nVolumen: ./:/var/www/html"]
    Web -->|"Red interna Docker (3306)\ndepends_on: service_healthy"| DB[("Contenedor: soci_db\n(mysql:8.0 utf8mb4)\nInit: Script_DB_SOCI.sql")]
```

1. **`Dockerfile` (`soci_web`):** Imagen `php:8.2-apache`, instalación de `pdo` y `pdo_mysql`, habilitación de `a2enmod rewrite` y `AllowOverride All`.
2. **`docker-compose.yml` (`web` + `db`):**
   - Servicio `db` (`mysql:8.0`) con variables `MYSQL_DATABASE: soci_db`, montaje de [Script_DB_SOCI.sql](file:///c:/xampp/htdocs/SOCI/Script%20DB/Script_DB_SOCI.sql) en `/docker-entrypoint-initdb.d/init.sql` y `healthcheck` con `$$` escapado (`mysqladmin ping -h localhost -u root -p$${MYSQL_ROOT_PASSWORD}`).
   - Servicio `web` en puerto `8080:80` con `depends_on: db: { condition: service_healthy }`.

---

## 4. Plan de Trabajo Detallado por Sprint

### 🏁 SPRINT 1: Infraestructura Docker, Design System Base, BD y Seguridad — *Cimientos* (15 SP | 40 Horas) ✅ COMPLETADO
**Entregable (Hito 1):** Contenedores Docker corriendo en `http://localhost:8080`, Layout base con el Design System oficial ([design_system_soci.md](file:///c:/xampp/htdocs/SOCI/Docs/design_system_soci.md)) y `HU-01`, `HU-02` y `HU-03` 100% operativas.

- **T1.1: Creación de Contenedores Docker, Setup de BD MySQL, Core Base y Layout del Design System (5 SP - 12h)**
  - [x] Crear `Dockerfile` y `docker-compose.yml` con `healthcheck` y carga automática de [Script_DB_SOCI.sql](file:///c:/xampp/htdocs/SOCI/Script%20DB/Script_DB_SOCI.sql).
  - [x] Levantar contenedores (`docker compose up -d --build`) y verificar las tablas y semillas en `soci_db`.
  - [x] Configurar `.htaccess`, `index.php`, `app/config/config.php` y `app/config/Database.php` (PDO con sentencias preparadas).
  - [x] Implementar el **Layout Maestro y Componentes del Design System ([design_system_soci.md](file:///c:/xampp/htdocs/SOCI/Docs/design_system_soci.md))**:
    - Integración de Tailwind CSS, fuente Google Fonts `Inter` (jerarquía H1 `24px`, H2 `18px`, Body `14px`, Caption `12px`) e iconografía **Material Symbols Outlined** (`school`, `smart_toy`, `auto_awesome`, `gavel`, `rule`).
    - Paleta corporativa (`blue-700` `#1D4ED8`, `slate-600` `#475569`, `emerald-600` `#059669`, `amber-600` `#D97706`, `red-600` `#DC2626`, fondo `slate-50` `#F8FAFC`, superficie `white` `#FFFFFF`, texto `slate-900` `#0F172A`).
    - Componentes reutilizables JS/HTML: **Snackbars/Toasts** (esquina inferior derecha, auto-cierre 4s), **Modales MD3** (`backdrop-blur-sm bg-slate-900/50`), **In-page Alerts** (`bg-red-50 text-red-700 border-red-200`), **Botones** (`min-h-[40px] rounded-md`), **Skeletons** (`animate-pulse`) y **Data Tables** (`even:bg-slate-50`, `hover:bg-blue-50`, paginación máx. 15 registros).
- **T1.2: Core MVC y Autenticación RBAC — [HU-01.md](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-01.md) (5 SP - 14h)**
  - [x] Implementar Router, Controlador Base, Modelo Base y `AuthMiddleware` (restricción de rutas por rol `Escenario 4`).
  - [x] Implementar Login con validación Regex de dominio institucional (*"Correo no autorizado."*, `Escenario 2`, `RN-03`), verificación de contraseña mínima 8 caracteres con **Bcrypt** (`RN-02`), validación de usuario e institución activos (`RN-01`, `Escenario 3`) y redirección por rol (`Escenario 1`).
  - [x] Maquetar la interfaz **UI 14.1** siguiendo el Design System (tarjeta `bg-white`, botón primario `bg-blue-700 min-h-[40px] rounded-md`, alertas `bg-red-50`, Material Symbols Outlined).
- **T1.3: Módulo de Auditoría Inmutable y Backups SQL — [HU-02.md](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-02.md) y [HU-03.md](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-03.md) (5 SP - 14h)**
  - [x] Implementar `AuditLogger` automático en cada acción crítica (`HU-02 Escenario 1`, `RN-03`).
  - [x] Construir la vista **Módulo de Auditoría (UI 14.2)** con Data Table Zebra-striped (`even:bg-slate-50`, `hover:bg-blue-50`), **paginación de máximo 15 registros por vista**, filtros por rango de fechas, usuario y acción (`Escenario 2`), botón *"Exportar Bitácora"* en CSV/PDF (`Escenario 3`) e inmutabilidad estricta (`Escenario 4`, `RN-01`, `RN-02`).
  - [x] Construir el **Módulo de Backups SQL (`HU-03`)**: script programable para ejecución semanal a las `02:00 AM` (`Escenario 1`, `RN-01`), botón primario *"Generar Backup Ahora"* con Snackbar de éxito de 4s (`Escenario 3`) y Data Table histórica (máx. 15 filas por página) con descarga directa `.sql` (`Escenario 2`, `RN-02`, `RN-03`).
  - [x] **Pruebas en Docker (Sprint 1):** Validar en `http://localhost:8080` todos los escenarios de `HU-01`, `HU-02`, `HU-03` y la fidelidad visual del Design System.

---

### 📚 SPRINT 2: Gestión Documental Base — *Carga CNOF y SaaS B2B* (13 SP | 35 Horas) ✅ COMPLETADO
**Entregable (Hito 2):** Módulos de Administración B2B y Dirección Académica (`HU-04`, `HU-05`, `HU-06` y `HU-07`) probados en Docker.

- **T2.1: Instituciones, Suscripciones B2B y CRUDs con Soft Delete — [HU-04.md](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-04.md) y [HU-05.md](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-05.md) (5 SP - 15h)**
  - [x] Implementar CRUD de Instituciones (`HU-04`): modal MD3 (`backdrop-blur-sm bg-slate-900/50`) de alta con RUC único de 11 dígitos (`RN-02`, `Escenario 1`), renovación de `suscripcion_fin` (`Escenario 2`), badges semánticos (`emerald-600`, `amber-600`, `red-600`), aislamiento multi-institución (`RN-03`) y bloqueo automático de acceso a docentes/directores cuando la suscripción esté vencida (`Escenario 3`, `RN-01`).
  - [x] Implementar CRUDs maestros de Usuarios, Roles y Programas (`HU-05`): Data Tables paginadas (máx. 15 registros), botones Ghost `text-blue-600`, formularios con sentencias preparadas PDO (`RN-02`, `RN-03`), filtros dinámicos (`Escenario 3`) y baja lógica **Soft Delete (`estado = 0`)** prohibiendo borrados en cascada (`Escenario 2`, `RN-01`).
- **T2.2: Carga Masiva y Estructurada de Programas CNOF — [HU-06.md](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-06.md) (5 SP - 12h)**
  - [x] Construir interfaz **Carga de Programas de Estudio (UI 14.3)** con iconos Material Symbols (`school`, `gavel`), zona *Drag & Drop* (máx. 10 MB, `RN-03`), checklist *"Estructura del Archivo"* (`CNOF`, `Competencias`, `Indicadores`, `Contenidos`, `Bibliografía`) y Data Table *"Historial de Cargas"* (máx. 15 registros).
  - [x] Implementar procesador de archivos `.csv`/`.json` (`Escenario 1`) con validación de esquema `UI-02` que muestre una In-page Alert roja (`bg-red-50 text-red-700 border-red-200`) con el mensaje *"Estructura de archivo inválida."* (`Escenario 2`), formulario de registro individual (`Escenario 3`), unicidad de `codigo_cnof` (`RN-02`) y bloqueo de edición para el rol Docente (`Escenario 4`, `RN-01`).
- **T2.3: Autorización de Docentes y Asignación de Unidades Didácticas — [HU-07.md](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-07.md) (3 SP - 8h)**
  - [x] Construir vista **Asignación de Programas a Docentes (UI 14.4)**: paneles en superficie `bg-white` de *Programas de Estudio* y *Docentes Disponibles* (solo docentes activos de la misma institución, `RN-02`), vinculación por semestre sin duplicados con Snackbar de éxito (`Escenario 1`, `RN-03`), edición/eliminación de asignaciones (`Escenario 3`) y filtro global para que cada docente visualice únicamente sus unidades asignadas (`Escenario 2`, `RN-01`).
  - [x] **Pruebas en Docker (Sprint 2):** Validar en `http://localhost:8080` todos los escenarios de `HU-04`, `HU-05`, `HU-06` y `HU-07`.

---

### 🤖 SPRINT 3: Motor de Inteligencia Artificial — *Core RAG y Copilotaje* (21 SP | 60 Horas) ✅ COMPLETADO
**Entregable (Hito 3):** Generación asistida, validación Guardrail y edición interactiva de Sílabos (`HU-08`) y Sesiones (`HU-09`) con Skeletons y controles Poka-Yoke probadas en Docker.

- **T3.1: Integración API REST LLM e Inyección de Contexto Estricto (8 SP - 20h)**
  - [x] Desarrollar `RagService.php` multi-proveedor (**OpenAI / Gemini / Anthropic + Simulador RAG Determinista**) que inyecte exclusivamente los datos oficiales de `Unidades_Didacticas` e `Indicadores_Logro` desde MySQL, controlando timeouts (`<= 15s` para sílabo en `HU-08 RN-02` y `5-8s` para bloque de sesión en `HU-09 RN-03`).
- **T3.2: Parser Guardrail Antialucinación y Filtros Matemáticos (5 SP - 15h)**
  - [x] Desarrollar `GuardrailParser.php`: validación de JSON Schema, contraste estricto contra `Indicadores_Logro` con rechazo y auto-reintento ante alucinaciones (*"Reintentando prompt por alucinación detectada."*, `HU-08 Escenario 3`) y validación matemática de horas teóricas + prácticas frente a los créditos oficiales (*"Los créditos no coinciden con las horas programadas."*, `HU-08 RN-04`).
- **T3.3: Workspaces Interactivos de Sílabo y Sesión de Aprendizaje — [HU-08.md](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-08.md) y [HU-09.md](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-09.md) (8 SP - 25h)**
  - [x] Construir **Workspace de Sílabo (UI 14.5 / 14.6)** aplicando la **Ley de Hick** (máx. 3-4 selectores por paso), icono `auto_awesome` en botón primario `bg-blue-700`, **Skeletons (`animate-pulse`) y Progress Bar** durante la generación (`5-15s`), renderizado de apartados obligatorios IESTP (`HU-08 Escenario 1`), bloqueo `readonly` de Unidad de Competencia, Créditos y Horas (`RN-01`), modo *Edición Manual* (`Escenario 2`), control **Poka-Yoke (`disabled`)** en botones críticos e Historial de Versiones.
  - [x] Construir **Workspace de Sesión de Aprendizaje (UI 14.8)**: verificación obligatoria de Sílabo Aprobado previo (`HU-09 RN-02`), estructura en **Inicio**, **Desarrollo** y **Cierre** (`Escenario 1`), **Modal MD3 (`backdrop-blur-sm bg-slate-900/50`) con editor enriquecido** para edición manual de un bloque específico y botón *"Regenerar con IA"* con Skeleton modular (`5-8s`, `Escenario 2`), alineamiento de Evaluación (`Escenario 4`) y validador cronológico que muestra alerta `amber-600`/`red-600` (*"Descuadre de tiempos pedagógicos."*) y aplica **Poka-Yoke (`disabled`)** al botón *"Guardar"* si los minutos no suman la duración total (`180 min`, `Escenario 3`, `RN-01`).
  - [x] **Pruebas en Docker (Sprint 3):** Validar en `http://localhost:8080` todos los escenarios de `HU-08` y `HU-09`.

---

### 📊 SPRINT 4: Evaluación, Exportación y Despliegue — *Cierre MVP* (13 SP | 35 Horas) ✅ COMPLETADO
**Entregable (Hito 4):** Generador de Instrumentos (`HU-10`), Exportación Institucional (`PDF/Word/CSV`) y Repositorio Histórico (`HU-11`) probados en Docker.

- **T4.1: Generador de Instrumentos de Evaluación Vigesimales — [HU-10.md](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-10.md) (5 SP - 15h)**
  - [x] Construir **Workspace de Instrumentos de Evaluación (UI 14.9)**: anclaje estricto al Indicador de Logro y Contenidos de una Sesión guardada (`Escenario 1`, `RN-02`), selector de *"Lista de Cotejo"* (Sí/No) o *"Rúbrica Analítica"* (Inicio, Proceso, Logrado) (`Escenario 2`), **Skeletons** de carga y Data Table matricial con encabezado institucional, criterios dinámicos, columna *"Puntaje Total"* y filas numeradas de *"Nombres y Apellidos"* (`Escenario 3`).
  - [x] Implementar edición manual en la tabla y recálculo automático vigesimal obligatorio (**20 puntos**), mostrando In-page Alert `bg-red-50 text-red-700 border-red-200` (*"El instrumento de evaluación debe totalizar 20 puntos."*) y aplicando **Poka-Yoke (`disabled`)** si no cuadra (`Escenario 4`, `RN-01`).
- **T4.2: Motor de Exportación Documental Normada (`HU-08 E4`, `HU-09 RN-04`, `HU-10 RN-03`) (3 SP - 10h)**
  - [x] Implementar exportación en **PDF y Word** para Sílabos (`HU-08 Escenario 4`) y Sesiones (`HU-09 RN-04`, con marca de agua *"BORRADOR"* que solo se retira cuando la sesión está en estado `Aprobado`), respetando márgenes, logotipos del IESTP y bloques de firmas.
  - [x] Implementar exportación en **PDF** (impresión y firma) y **Excel / CSV** (registro digital de notas) para las Listas de Cotejo y Rúbricas (`HU-10 RN-03`).
- **T4.3: Repositorio Histórico Institucional y QA Final — [HU-11.md](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-11.md) (5 SP - 10h)**
  - [x] Construir **Repositorio Histórico (`HU-11`)**: Data Table con Zebra-striping (`even:bg-slate-50`), `hover:bg-blue-50` y **paginación de máximo 15 registros por vista**, filtrado por semestre, programa, unidad didáctica y tipo (`Escenario 1`), modal de vista previa y descarga PDF desde `contenido_json` (`Escenario 2`, `RN-02`), visibilidad por rol (`RN-03`) y bloqueo estricto de **solo lectura** para semestres cerrados (`semestre_cerrado = 1`, `Escenario 3`, `RN-01`).
  - [x] **Pruebas E2E en Docker (Sprint 4):** Validar en `http://localhost:8080` todos los escenarios de `HU-10`, `HU-11` y el cumplimiento íntegro del Design System.
