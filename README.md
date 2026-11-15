# 🎓 SOCI — Sistema de Orquestación Curricular Inteligente

> **Plataforma SaaS EdTech de Copilotaje Pedagógico Restringido (RAG + Guardrail Determinista) para Institutos de Educación Superior Tecnológica (IESTP)**  
> **Autor:** José Eriberto Pinares Mejía — *Universidad Continental*  
> **Normativa Base:** Ley N.° 30512, D.S. N.° 010-2017-MINEDU y RVM N.° 049-2022-MINEDU (LAG y CNOF)

---

## 📋 Tabla de Contenidos

1. [Descripción General del Proyecto](#-1-descripción-general-del-proyecto)
2. [Factor de Innovación: Copilotaje Pedagógico Restringido](#-2-factor-de-innovación-copilotaje-pedagógico-restringido)
3. [Roles del Sistema (RBAC)](#-3-roles-del-sistema-rbac)
4. [Arquitectura de la Solución](#-4-arquitectura-de-la-solución)
5. [Stack Tecnológico](#-5-stack-tecnológico)
6. [Estructura del Proyecto](#-6-estructura-del-proyecto)
7. [Diseño de Base de Datos (MySQL 8.0 - 3FN)](#-7-diseño-de-base-de-datos-mysql-80---3fn)
8. [Historias de Usuario (Backlog Completo)](#-8-historias-de-usuario-backlog-completo)
9. [Validaciones, Guardrails y Calidad ISO/IEC 25010](#-9-validaciones-guardrails-y-calidad-isoiec-25010)
10. [Planificación de Implementación (Scrum - 4 Sprints)](#-10-planificación-de-implementación-scrum---4-sprints)
11. [Guía de Instalación y Despliegue Local](#-11-guía-de-instalación-y-despliegue-local)

---

## 🎯 1. Descripción General del Proyecto

Los **Institutos de Educación Superior Tecnológica (IESTP)** en el Perú enfrentan una alta sobrecarga cognitiva y administrativa durante la planificación micro-curricular al inicio de cada semestre. Los docentes de especialidades técnicas deben redactar y alinear manualmente sus **Sílabos**, **Sesiones de Aprendizaje** e **Instrumentos de Evaluación** (Rúbricas, Listas de Cotejo etc.) en estricto cumplimiento con:
- El **Catálogo Nacional de la Oferta Formativa (CNOF)**.
- Los **Lineamientos Académicos Generales (LAG)** estipulados en la **RVM N.° 049-2022-MINEDU**.
- Las **Condiciones Básicas de Calidad (CBC)** exigidas para el licenciamiento institucional (**RVM N.° 103-2022-MINEDU**).
- plan de estudio de los programas de estudios(Ejemplo :Programas de Gastronomia y Construccion Civil)

El uso libre de modelos de Inteligencia Artificial de propósito general (como ChatGPT o Gemini sin contexto restringido) introduce el riesgo crítico de **alucinación normativa** (invención de competencias, capacidades o indicadores inexistentes en el plan de estudios oficial), invalidando legal y pedagógicamente los documentos generados.

**SOCI (Sistema de Orquestación Curricular Inteligente)** resuelve este problema integrando una arquitectura web **PHP 8.2 Vanilla MVC** con **Inteligencia Artificial Generativa bajo el patrón RAG (Retrieval-Augmented Generation)** y un **Parser Guardrail Determinista**, transformando al docente de un *"redactor operativo desde cero"* a un *"validador estratégico"* de borradores inteligentes (*Zero-Draft*) 100 % alineados al CNOF.

---

## 💡 2. Factor de Innovación: Copilotaje Pedagógico Restringido

| Dimensión | Solución Tradicional (Manual) | IA Libre (ChatGPT / LLM sin control) | **Plataforma SOCI (RAG + Guardrail)** |
| :--- | :--- | :--- | :--- |
| **Alineamiento Normativo (MINEDU)** | Alto, pero propenso a errores humanos de transcripción | ❌ Nulo (alto riesgo de alucinación de competencias) | ✅ **100 % Garantizado** (inyección estricta desde BD MySQL) |
| **Tiempo de Elaboración** | Semanas al inicio de cada semestre | Segundos, pero requiere corrección normativa total | ✅ **< 15 segundos** por sílabo y **5–8 s** por bloque de sesión |
| **Rigor Pedagógico** | Variable según formación pedagógica del docente | Asume marcos foráneos no adaptados a IESTP | ✅ **Alineamiento Constructivo** (Indicador ➔ Sesión ➔ Rúbrica vigesimal) |
| **Trazabilidad Institucional** | Archivos sueltos (Word/PDF sin control central) | Conversaciones efímeras no auditables | ✅ **Repositorio Histórico Perenne** en formato JSON + Auditoría de Logs |

---

## 👥 3. Roles del Sistema (RBAC)

El acceso a la plataforma está gobernado por Control de Acceso Basado en Roles (**RBAC**) y aislamiento multi-institución (**SaaS B2B**):

1. **Administrador (`Admin`)**:
   - Administra globalmente la plataforma SaaS, da de alta a las instituciones (**IESTP**) y controla la vigencia de sus **suscripciones B2B** (`HU-04`).
   - Gestiona todos los CRUDs maestros del sistema aplicando borrado lógico (**Soft Delete**) para proteger el historial académico (`HU-05`).
   - Supervisa y exporta la **Bitácora de Auditoría de Logs** inmutable (`HU-02`) y gestiona las **copias de seguridad (backups SQL)** automáticas y bajo demanda (`HU-03`).

2. **Director (`Director`)**:
   - Administra la configuración académica de su institución.
   - Realiza la **carga estructurada de los Programas de Estudio** alineados al **CNOF** (competencias, capacidades, indicadores de logro, contenidos, horas, créditos y bibliografía) mediante formularios o archivos CSV/JSON (`HU-06`).
   - Autoriza a los docentes de su institución y les **asigna sus Unidades Didácticas** por semestre lectivo (`HU-07`).

3. **Docente (`Docente`)**:
   - Pertenece obligatoriamente a una institución con suscripción activa y visualiza únicamente las Unidades Didácticas que le han sido asignadas (`HU-07`).
   - Genera, edita manualmente y aprueba **Sílabos Institucionales** de 18 semanas (16 lectivas + 2 EFSRT) asistidos por IA (`HU-08`).
   - Genera, edita y regenera modularmente por bloques **Sesiones de Aprendizaje** (Inicio, Desarrollo, Cierre) ancladas a los indicadores de su sílabo aprobado (`HU-09`).
   - Genera y recalcula **Instrumentos de Evaluación** (**Rúbricas Analíticas** y **Listas de Cotejo**) bajo el sistema vigesimal (20 puntos) con nómina de estudiantes (`HU-10`).
   - Consulta y descarga documentos en formato **PDF / Word / CSV** desde el **Repositorio Histórico Institucional** (`HU-11`).

---

## 🏗️ 4. Arquitectura de la Solución

SOCI implementa una arquitectura en **4 capas desacopladas**:

```mermaid
flowchart TD
    subgraph Cliente["1. Capa de Presentación (Cliente Web)"]
        UI["Interfaces Web Responsivas (HTML5 + Tailwind CSS + JS)\nLogin | Panel Admin | Panel Director | Workspace Docente IA"]
    end

    subgraph Servidor["2. Capa de Lógica y Control (Backend PHP 8.2 Vanilla MVC)"]
        Router["Front Controller & Middleware RBAC / Suscripciones"]
        Controllers["Controladores MVC (Auth, Admin, CNOF, Silabo, Sesion, Evaluacion)"]
        Ingesta["Módulo de Ingesta RAG (Extractor de Contexto Estricto JSON)"]
        Guardrail["4. Capa de Validación Determinista (Parser Guardrail Antialucinación)"]
        Exporter["Motor de Exportación Normada (FPDF / Dompdf / CSV)"]
    end

    subgraph Datos["3. Capa de Persistencia (MySQL 8.0)"]
        DB[("Base de Datos Relacional 3FN + JSON\nsoci_db\n(Instituciones, Usuarios, CNOF, Documentos, Logs)")]
    end

    subgraph IA["Capa de Inteligencia Artificial (Externa)"]
        LLM["API REST LLM (OpenAI GPT-4o / Anthropic Claude)\nSystem Prompt Cerrado y Determinista"]
    end

    UI <-->|"Peticiones HTTP / Fetch AJAX"| Router
    Router --> Controllers
    Controllers <-->|"PDO Sentencias Preparadas"| DB
    Controllers --> Ingesta
    Ingesta -->|"1. Extrae CNOF oficial"| DB
    Ingesta -->|"2. Inyecta Prompt RAG con JSON cerrado"| LLM
    LLM -->|"3. Devuelve borrador estructurado JSON"| Guardrail
    Guardrail -->|"4a. Rechaza y reintenta si hay alucinación"| Ingesta
    Guardrail -->|"4b. Persiste y renderiza documento validado"| DB
    Controllers --> Exporter
```

### Flujo del Motor RAG y Guardrail Determinista:
1. **Extracción de Contexto Estricto:** Cuando el docente solicita generar un sílabo, sesión o instrumento, el backend extrae desde MySQL únicamente la unidad de competencia, créditos, horas e indicadores oficiales del CNOF asignados a esa Unidad Didáctica.
2. **Inyección de System Prompt Cerrado:** Se construye un prompt estructurado que prohíbe explícitamente al LLM inventar indicadores o alterar créditos/horas, exigiendo una salida en formato **JSON Schema** estricto.
3. **Validación Bidireccional (Parser Guardrail):** El parser en PHP intercepta la respuesta del LLM antes de mostrarla al usuario. Verifica que:
   - El JSON cumpla con el esquema esperado.
   - Los indicadores de logro devueltos coincidan exactamente con los IDs/textos registrados en MySQL.
   - Las horas teóricas/prácticas cuadren con los créditos (`HU-08`), los minutos de los momentos pedagógicos sumen la duración total de la clase (`HU-09`) y los puntajes de evaluación sumen exactamente 20 puntos (`HU-10`).
4. **Auto-Reintento Transparente:** Si el parser detecta una desviación o alucinación, rechaza la respuesta y reintenta el prompt automáticamente sin exponer contenido inválido al docente.

---

## 🛠️ 5. Stack Tecnológico

- **Backend:** PHP 8.2+ bajo arquitectura **Vanilla MVC** (orientado a objetos, ligero, sin sobrecarga de frameworks pesados).
- **Base de Datos:** **MySQL 8.0** con soporte nativo para columnas tipo `JSON` y codificación `utf8mb4_unicode_ci` (acceso mediante `PDO` con sentencias preparadas).
- **Frontend:** HTML5 semántico, **Tailwind CSS** (diseño modular y responsivo para laptops y tablets) y JavaScript (ES6+ Fetch API para edición interactiva, regeneración modular por bloques y validaciones en tiempo real).
- **Motor de IA (LLM):** Integración vía `cURL` / API REST con **OpenAI (GPT-4o)** o **Anthropic (Claude)**.
- **Generación Documental:** Librerías **Dompdf / FPDF** para exportación de documentos normados con logotipos y firmas institucionales en PDF, además de exportación en Word y Excel/CSV.
- **Infraestructura:** Entorno local sobre Apache/MySQL (XAMPP / Docker) y despliegue Cloud proyectado en AWS (EC2 + RDS MySQL) o DigitalOcean VPS.

---

## 📂 6. Estructura del Proyecto

```text
SOCI/
├── app/
│   ├── config/              # Configuración global, conexión PDO MySQL y credenciales de API LLM
│   ├── core/                # Núcleo MVC (Router, Controller base, Model base, Middleware RBAC, Logger)
│   ├── controllers/         # Controladores (AuthController, AdminController, DirectorController, DocenteController, ApiIaController)
│   ├── models/              # Modelos de acceso a datos (Usuario, Institucion, ProgramaEstudio, UnidadDidactica, DocumentoAcademico, AuditoriaLog)
│   ├── services/            # Servicios especializados:
│   │   ├── RagService.php           # Construcción de System Prompts e integración con API LLM
│   │   ├── GuardrailParser.php      # Validación semántica y matemática antialucinación
│   │   ├── PdfExportService.php     # Generación de PDFs institucionales (Sílabos, Sesiones, Rúbricas)
│   │   └── BackupService.php        # Generación y descarga de copias SQL de soci_db
│   └── views/               # Vistas organizadas por rol y módulo (auth/, admin/, director/, docente/, layouts/)
├── public/                  # Punto de entrada público (index.php) y recursos estáticos
│   ├── assets/
│   │   ├── css/             # Estilos compilados / Tailwind CSS
│   │   ├── js/              # Scripts de validación Poka-Yoke, editor interactivo y llamadas AJAX
│   │   └── img/             # Logotipos institucionales
│   ├── .htaccess            # Reescritura de URLs amigables hacia public/index.php
│   └── index.php            # Front Controller de la aplicación
├── database/
│   ├── schema.sql           # Script DDL oficial en 3FN (soci_db)
│   ├── seeds.sql            # Datos semilla de prueba (Roles, IESTP Todas las Artes, usuarios y CNOF base)
│   └── backups/             # Directorio protegido de respaldos automáticos (.sql)
├── Docs/
│   ├── PA2_Pinares_Mejia_Jose_Eriberto_v0.3.pdf   # Especificación técnica completa del proyecto
│   └── HU/                  # Especificación detallada de las 11 Historias de Usuario
│       ├── ThemplateHU.md
│       ├── Historias de usuario.md
│       └── HU-01.md ... HU-11.md
└── README.md                # Documentación general de la implementación
```

---

## 🗄️ 7. Diseño de Base de Datos (MySQL 8.0 - 3FN)

El modelo de datos está normalizado en **Tercera Forma Normal (3FN)** e incorpora almacenamiento híbrido (`JSON`) en la entidad `Documentos_Academicos` para conservar las estructuras generadas por el motor de IA.

### Diagrama Entidad-Relación

```mermaid
erDiagram
    Roles ||--o{ Usuarios : "asigna (rol_id)"
    Instituciones ||--o{ Usuarios : "pertenece (institucion_id)"
    Instituciones ||--o{ Programas_Estudio : "oferta (institucion_id)"
    Programas_Estudio ||--o{ Unidades_Didacticas : "contiene (programa_id)"
    Usuarios ||--o{ Auditoria_Logs : "registra (usuario_id)"
    Usuarios ||--o{ Docente_Unidad : "dicta (usuario_id)"
    Unidades_Didacticas ||--o{ Docente_Unidad : "asignada_en (unidad_id)"
    Docente_Unidad ||--o{ Documentos_Academicos : "genera (docente_unidad_id)"

    Instituciones {
        INT id PK
        VARCHAR(150) nombre
        VARCHAR(11) ruc UK
        DATE suscripcion_fin
        BOOLEAN estado
    }
    Roles {
        INT id PK
        VARCHAR(50) nombre_rol UK
    }
    Usuarios {
        INT id PK
        INT institucion_id FK
        INT rol_id FK
        VARCHAR(100) nombre
        VARCHAR(100) email UK
        VARCHAR(255) password_hash
        BOOLEAN estado
    }
    Programas_Estudio {
        INT id PK
        INT institucion_id FK
        VARCHAR(150) nombre_programa
        VARCHAR(50) codigo_cnof UK
    }
    Unidades_Didacticas {
        INT id PK
        INT programa_id FK
        VARCHAR(150) nombre
        INT creditos
        INT horas
    }
    Docente_Unidad {
        INT id PK
        INT usuario_id FK
        INT unidad_id FK
        VARCHAR(10) semestre
    }
    Documentos_Academicos {
        INT id PK
        INT docente_unidad_id FK
        ENUM tipo "Silabo | Sesion | Rubrica"
        JSON contenido_json
        DATETIME fecha_generacion
        ENUM estado "Borrador | Aprobado"
    }
    Auditoria_Logs {
        INT id PK
        INT usuario_id FK
        VARCHAR(255) accion
        VARCHAR(45) ip_address
        DATETIME timestamp
    }
```

### Script DDL Base (`soci_db`)

```sql
CREATE DATABASE soci_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE soci_db;

-- 1. Entidad: Instituciones
CREATE TABLE Instituciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    ruc VARCHAR(11) NOT NULL UNIQUE,
    suscripcion_fin DATE NOT NULL,
    estado BOOLEAN DEFAULT 1
);

-- 2. Entidad: Roles
CREATE TABLE Roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_rol VARCHAR(50) NOT NULL UNIQUE
);

-- 3. Entidad: Usuarios
CREATE TABLE Usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    institucion_id INT NOT NULL,
    rol_id INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    estado BOOLEAN DEFAULT 1,
    FOREIGN KEY (institucion_id) REFERENCES Instituciones(id),
    FOREIGN KEY (rol_id) REFERENCES Roles(id)
);

-- 4. Entidad: Programas_Estudio (Alineado al CNOF)
CREATE TABLE Programas_Estudio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    institucion_id INT NOT NULL,
    nombre_programa VARCHAR(150) NOT NULL,
    codigo_cnof VARCHAR(50) NOT NULL UNIQUE,
    FOREIGN KEY (institucion_id) REFERENCES Instituciones(id)
);

-- 5. Entidad: Unidades_Didacticas
CREATE TABLE Unidades_Didacticas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    programa_id INT NOT NULL,
    nombre VARCHAR(150) NOT NULL,
    creditos INT NOT NULL,
    horas INT NOT NULL,
    FOREIGN KEY (programa_id) REFERENCES Programas_Estudio(id)
);

-- 6. Entidad (Tabla Intermedia): Docente_Unidad
CREATE TABLE Docente_Unidad (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    unidad_id INT NOT NULL,
    semestre VARCHAR(10) NOT NULL,
    FOREIGN KEY (usuario_id) REFERENCES Usuarios(id),
    FOREIGN KEY (unidad_id) REFERENCES Unidades_Didacticas(id)
);

-- 7. Entidad: Documentos_Academicos (Almacena el JSON de la IA)
CREATE TABLE Documentos_Academicos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    docente_unidad_id INT NOT NULL,
    tipo ENUM('Silabo', 'Sesion', 'Rubrica') NOT NULL,
    contenido_json JSON NOT NULL,
    fecha_generacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('Borrador', 'Aprobado') DEFAULT 'Borrador',
    FOREIGN KEY (docente_unidad_id) REFERENCES Docente_Unidad(id)
);

-- 8. Entidad: Auditoria_Logs
CREATE TABLE Auditoria_Logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    accion VARCHAR(255) NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    timestamp DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES Usuarios(id)
);
```

---

## 📌 8. Historias de Usuario (Backlog Completo)

Toda la especificación funcional se encuentra documentada individualmente en la carpeta [`Docs/HU/`](file:///c:/xampp/htdocs/SOCI/Docs/HU):

| ID | Historia de Usuario | Rol | Prioridad | Estimación | Sprint |
| :--- | :--- | :--- | :---: | :---: | :---: |
| [**HU-01**](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-01.md) | Autenticación mediante correo electrónico institucional y control de acceso RBAC | Todos | Alta | 5 SP | Sprint 1 |
| [**HU-02**](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-02.md) | Módulo de auditoría y bitácora inmutable de logs del sistema | Administrador | Alta | 3 SP | Sprint 1 |
| [**HU-03**](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-03.md) | Módulo de copias de seguridad (backups SQL) automatizadas y descarga | Administrador | Alta | 2 SP | Sprint 1 |
| [**HU-04**](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-04.md) | Registro de instituciones (IESTP) y administración de suscripciones B2B | Administrador | Alta | 3 SP | Sprint 2 |
| [**HU-05**](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-05.md) | Administración integral de CRUDs base del sistema con Soft Delete | Administrador | Alta | 2 SP | Sprint 2 |
| [**HU-06**](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-06.md) | Carga estructurada y gestión de programas de estudio alineados al CNOF | Director | Alta | 5 SP | Sprint 2 |
| [**HU-07**](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-07.md) | Autorización de docentes y asignación de Unidades Didácticas por semestre | Director | Alta | 3 SP | Sprint 2 |
| [**HU-08**](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-08.md) | Generación asistida y edición de Sílabo Institucional (Copilotaje IA + Guardrail) | Docente | Alta | 8 SP | Sprint 3 |
| [**HU-09**](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-09.md) | Generación asistida y edición modular de Sesión de Aprendizaje | Docente | Alta | 13 SP | Sprint 3 |
| [**HU-10**](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-10.md) | Generación asistida de Instrumentos de Evaluación (Rúbricas y Listas de Cotejo) | Docente | Alta | 10 SP | Sprint 4 |
| [**HU-11**](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-11.md) | Repositorio histórico institucional de sílabos, sesiones y rúbricas | Docente / Director | Alta | 5 SP | Sprint 4 |

---

## 🛡️ 9. Validaciones, Guardrails y Calidad ISO/IEC 25010

### Matriz de Validación de Datos en Interfaces y Backend (Poka-Yoke)

| Interfaz / Módulo | Campo / Entidad | Tipo de Validación | Regla de Negocio / Mensaje de Error |
| :--- | :--- | :--- | :--- |
| **UI-01: Login** | `email` | Formato (Regex) | Debe pertenecer al dominio institucional autorizado (ej. `@iestptodaslasartes.edu.pe`).<br>**Error:** *"Correo no autorizado."* |
| **UI-01: Login** | `password` | Seguridad y Longitud | Mínimo 8 caracteres, verificación obligatoria con hash **Bcrypt** (`password_verify`). |
| **UI-02: Carga CNOF** | `archivo_cnof` | Extensión y Schema | Acepta formatos estructurados (`.csv`, `.json`) validando encabezados oficiales del MINEDU.<br>**Error:** *"Estructura de archivo inválida."* |
| **UI-03: Workspace (Sílabo)** | `promedio_horas` | Lógica de Negocio | `Horas Teóricas + Prácticas` en las 16 semanas lectivas deben coincidir con el creditaje oficial de la U.D.<br>**Error:** *"Los créditos no coinciden con las horas programadas."* |
| **UI-03: Workspace (Sesión)** | `tiempo_minutos` | Lógica de Negocio | Sumatoria de minutos (`Inicio + Desarrollo + Cierre`) debe ser exactamente igual a la duración total de la sesión (ej. `180 min`). Si hay descuadre, el botón **"Guardar"** se deshabilita.<br>**Error:** *"Descuadre de tiempos pedagógicos."* |
| **UI-03: Guardrail IA** | `indicador_logro` | Integridad Referencial | El parser bloquea textos del LLM que inventen indicadores no matriculados en la BD MySQL.<br>**Error interno:** *"Reintentando prompt por alucinación detectada."* |
| **UI-04: Evaluación** | `puntaje_criterio` | Sistema Vigesimal | La suma de los puntajes máximos de los criterios debe ser exactamente **20 puntos**.<br>**Error:** *"El instrumento de evaluación debe totalizar 20 puntos."* |
| **Global (Todos los CRUD)** | Inputs de formulario | Sanitización | Prevención de inyección SQL y XSS mediante sentencias preparadas de `PDO` y escapado de salida HTML. |

### Atributos de Calidad (Estándar ISO/IEC 25010)
1. **Adecuación Funcional (Exactitud):** Cumplimiento normativo del 100 % respecto al CNOF y LAG (RVM N.° 049-2022-MINEDU) gracias a la inmutabilidad de datos oficiales y el parser antialucinación.
2. **Eficiencia de Desempeño (Comportamiento Temporal):** Latencia máxima acotada a **≤ 15 segundos** para la generación completa de un sílabo (`HU-08`) y **5 a 8 segundos** para la regeneración modular de bloques de sesión (`HU-09`), acompañada de barras de progreso y *skeletons* en UI.
3. **Seguridad (Confidencialidad y Trazabilidad):** Cifrado Bcrypt, control de sesión RBAC, bloqueo automático por vencimiento de suscripción institucional y registro inmutable en `Auditoria_Logs`.
4. **Mantenibilidad (Modularidad):** Separación estricta entre Modelos (PDO), Controladores/Servicios (Orquestación RAG y Guardrail) y Vistas (Tailwind CSS).

---

## 🗓️ 10. Planificación de Implementación (Scrum - 4 Sprints)

El desarrollo se organiza en **4 Sprints de 1 semana** (62 Puntos de Historia / 170 horas estimadas):

| Sprint | Fase / Hito (Milestone) | Tareas Técnicas e Historias Asociadas | Esfuerzo |
| :--- | :--- | :--- | :---: |
| **Sprint 1** | **HITO 1: Arquitectura Base y Seguridad Desplegada** | • **T1.1:** Setup de BD MySQL (`soci_db`) y configuración de entorno base.<br>• **T1.2:** Desarrollo del Core MVC y módulo de Autenticación RBAC ([HU-01](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-01.md)).<br>• **T1.3:** Implementación de bitácora de auditoría ([HU-02](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-02.md)) y backups automatizados ([HU-03](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-03.md)). | **15 SP**<br>*(40 h)* |
| **Sprint 2** | **HITO 2: Gestión Documental Operativa (Carga CNOF)** | • **T2.1:** CRUDs institucionales, usuarios con Soft Delete y control de suscripciones B2B ([HU-04](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-04.md), [HU-05](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-05.md)).<br>• **T2.2:** Módulo de carga masiva y estructurada del CNOF con validación de esquema ([HU-06](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-06.md)).<br>• **T2.3:** Lógica relacional para asignación Docente ↔ Unidad Didáctica ([HU-07](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-07.md)). | **13 SP**<br>*(35 h)* |
| **Sprint 3** | **HITO 3: Copilotaje IA Funcional (Core RAG)** | • **T3.1:** Integración de API REST LLM (OpenAI/Anthropic) e inyección de contexto estricto.<br>• **T3.2:** Programación del Guardrail (Parser Antialucinación) y filtros semánticos.<br>• **T3.3:** Módulo generador interactivo de Sílabos ([HU-08](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-08.md)) y Sesiones de Aprendizaje con regeneración por bloques ([HU-09](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-09.md)). | **21 SP**<br>*(60 h)* |
| **Sprint 4** | **HITO 4: Evaluación y Release Candidate (MVP Terminado)** | • **T4.1:** Módulo generador de Instrumentos de Evaluación vigesimales: Rúbricas y Listas de Cotejo ([HU-10](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-10.md)).<br>• **T4.2:** Exportación de documentos normados en PDF, Word y Excel/CSV.<br>• **T4.3:** Despliegue del Repositorio Histórico ([HU-11](file:///c:/xampp/htdocs/SOCI/Docs/HU/HU-11.md)), pruebas QA y validación de latencia (< 15 s). | **13 SP**<br>*(35 h)* |

---

## 🚀 11. Guía de Instalación y Despliegue Local

### Requisitos Previos
- **Servidor Web:** Apache 2.4+ con `mod_rewrite` habilitado (XAMPP / Laragon / Docker).
- **PHP:** Versión **8.2** o superior con extensiones `pdo_mysql`, `curl`, `mbstring` y `json` activas.
- **Base de Datos:** MySQL **8.0+**.
- **API Key de IA:** Clave activa de OpenAI (`OPENAI_API_KEY`) o Anthropic (`ANTHROPIC_API_KEY`).

### Pasos de Configuración
1. **Ubicación del proyecto:** Clonar o descomprimir el repositorio dentro del directorio público del servidor web:
   ```bash
   c:\xampp\htdocs\SOCI
   ```
2. **Inicializar la Base de Datos:**
   - Abrir **phpMyAdmin** o consola MySQL y ejecutar el script DDL (`database/schema.sql`) y los datos semilla (`database/seeds.sql`).
3. **Configurar Variables de Entorno / Conexión:**
   - Ajustar las credenciales de base de datos (`DB_HOST`, `DB_NAME=soci_db`, `DB_USER`, `DB_PASS`) y la clave de API del motor LLM en el archivo de configuración de la aplicación (`app/config/config.php` o `.env`).
4. **Acceso al Sistema:**
   - Iniciar los servicios **Apache** y **MySQL** en el panel de control de XAMPP.
   - Ingresar desde el navegador a: `http://localhost/SOCI/`
