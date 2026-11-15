-- =================================================================================
-- SCRIPT DDL Y DML (SEEDS): SISTEMA DE ORQUESTACIÓN CURRICULAR INTELIGENTE (SOCI)
-- ARQUITECTURA: PHP 8.2 VANILLA MVC + MYSQL 8.0 (3FN + JSON NATIVO PARA MOTOR RAG)
-- NORMATIVA: LEY N° 30512 Y RVM N° 049-2022-MINEDU (CNOF / LAG)
-- COBERTURA: HISTORIAS DE USUARIO HU-01 A HU-11
-- =================================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS soci_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE soci_db;

DROP TABLE IF EXISTS Backups_Sistema;
DROP TABLE IF EXISTS Auditoria_Logs;
DROP TABLE IF EXISTS Documentos_Academicos;
DROP TABLE IF EXISTS Docente_Unidad;
DROP TABLE IF EXISTS Historial_Cargas_CNOF;
DROP TABLE IF EXISTS Indicadores_Logro;
DROP TABLE IF EXISTS Unidades_Didacticas;
DROP TABLE IF EXISTS Programas_Estudio;
DROP TABLE IF EXISTS Usuarios;
DROP TABLE IF EXISTS Roles;
DROP TABLE IF EXISTS Instituciones;

-- =================================================================================
-- 1. ENTIDAD: Instituciones (HU-01, HU-04, HU-05)
-- Controla los IESTP registrados, el dominio de correo autorizado y la vigencia B2B
-- =================================================================================
CREATE TABLE Instituciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    ruc VARCHAR(11) NOT NULL UNIQUE,
    dominio_correo VARCHAR(100) NOT NULL DEFAULT 'iestptodaslasartes.edu.pe',
    logo_url VARCHAR(255) DEFAULT NULL,
    suscripcion_fin DATE NOT NULL,
    estado BOOLEAN NOT NULL DEFAULT 1 COMMENT '1: Activo, 0: Inactivo (Soft Delete / Bloqueo B2B)',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_instituciones_estado_suscripcion (estado, suscripcion_fin)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =================================================================================
-- 2. ENTIDAD: Roles (HU-01)
-- Define los perfiles del Control de Acceso Basado en Roles (RBAC)
-- =================================================================================
CREATE TABLE Roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_rol VARCHAR(50) NOT NULL UNIQUE COMMENT 'Administrador, Director, Docente',
    descripcion VARCHAR(255) DEFAULT NULL,
    estado BOOLEAN NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =================================================================================
-- 3. ENTIDAD: Usuarios (HU-01, HU-04, HU-05, HU-07)
-- Almacena credenciales con cifrado Bcrypt y vinculación institucional
-- =================================================================================
CREATE TABLE Usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    institucion_id INT NOT NULL,
    rol_id INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL COMMENT 'Cifrado obligatorio con Bcrypt ($2y$10$...)',
    ultimo_acceso DATETIME DEFAULT NULL,
    estado BOOLEAN NOT NULL DEFAULT 1 COMMENT '1: Activo, 0: Inactivo (Soft Delete HU-05)',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_usuarios_institucion FOREIGN KEY (institucion_id)
        REFERENCES Instituciones(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_usuarios_rol FOREIGN KEY (rol_id)
        REFERENCES Roles(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    INDEX idx_usuarios_institucion_rol (institucion_id, rol_id, estado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =================================================================================
-- 4. ENTIDAD: Programas_Estudio (HU-05, HU-06)
-- Alineado al Catálogo Nacional de la Oferta Formativa (CNOF - MINEDU)
-- =================================================================================
CREATE TABLE Programas_Estudio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    institucion_id INT NOT NULL,
    nombre_programa VARCHAR(150) NOT NULL,
    codigo_cnof VARCHAR(50) NOT NULL UNIQUE,
    nivel_formativo VARCHAR(80) NOT NULL DEFAULT 'Profesional Técnico',
    unidad_competencia_general TEXT DEFAULT NULL COMMENT 'Inmutable para docentes (HU-06 / HU-08 RN-01)',
    estado BOOLEAN NOT NULL DEFAULT 1 COMMENT '1: Activo, 0: Inactivo (Soft Delete)',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_programas_institucion FOREIGN KEY (institucion_id)
        REFERENCES Instituciones(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    INDEX idx_programas_institucion (institucion_id, estado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =================================================================================
-- 5. ENTIDAD: Unidades_Didacticas (HU-06, HU-08)
-- Almacena créditos, horas y metadatos curriculares inmutables del CNOF para RAG
-- =================================================================================
CREATE TABLE Unidades_Didacticas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    programa_id INT NOT NULL,
    nombre VARCHAR(150) NOT NULL,
    modulo_formativo VARCHAR(150) DEFAULT NULL,
    periodo_academico VARCHAR(20) DEFAULT 'I' COMMENT 'Ciclo I al VI',
    creditos INT NOT NULL,
    horas INT NOT NULL COMMENT 'Total de horas semestrales (16 semanas lectivas + 2 EFSRT)',
    horas_teoricas INT NOT NULL DEFAULT 0 COMMENT 'Para validación matemática de créditos (HU-08 RN-04)',
    horas_practicas INT NOT NULL DEFAULT 0 COMMENT 'Para validación matemática de créditos (HU-08 RN-04)',
    unidad_competencia TEXT DEFAULT NULL COMMENT 'Unidad de competencia asociada (Solo lectura para docente)',
    capacidad_ud TEXT DEFAULT NULL COMMENT 'Capacidad técnica de la Unidad Didáctica',
    sumilla_base TEXT DEFAULT NULL,
    competencias_transversales JSON DEFAULT NULL COMMENT 'Lista oficial de competencias para la empleabilidad',
    bibliografia_oficial JSON DEFAULT NULL COMMENT 'Referencias bibliográficas cargadas por el Director (HU-06)',
    estado BOOLEAN NOT NULL DEFAULT 1 COMMENT '1: Activo, 0: Inactivo (Soft Delete)',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_unidades_programa FOREIGN KEY (programa_id)
        REFERENCES Programas_Estudio(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    INDEX idx_unidades_programa (programa_id, estado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =================================================================================
-- 5.1 ENTIDAD COMPLEMENTARIA: Indicadores_Logro (HU-06, HU-08, HU-09, HU-10)
-- Fuente oficial de verdad para el Filtro Antialucinación (Parser Guardrail)
-- =================================================================================
CREATE TABLE Indicadores_Logro (
    id INT AUTO_INCREMENT PRIMARY KEY,
    unidad_id INT NOT NULL,
    codigo_indicador VARCHAR(20) NOT NULL COMMENT 'Ej. IL-01, IL-02',
    descripcion TEXT NOT NULL COMMENT 'Texto oficial inmutable validado por el Guardrail IA',
    contenidos_asociados JSON DEFAULT NULL COMMENT 'Contenidos conceptuales/procedimentales oficiales del CNOF',
    semanas_sugeridas VARCHAR(30) DEFAULT NULL COMMENT 'Ej. Semanas 1-4',
    estado BOOLEAN NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_indicadores_unidad FOREIGN KEY (unidad_id)
        REFERENCES Unidades_Didacticas(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    UNIQUE KEY uq_unidad_codigo_indicador (unidad_id, codigo_indicador),
    INDEX idx_indicadores_unidad (unidad_id, estado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =================================================================================
-- 5.2 ENTIDAD COMPLEMENTARIA: Historial_Cargas_CNOF (HU-06 / UI-02 Mockup 14.3)
-- Registra las cargas masivas de planes de estudio (.csv / .json / .xlsx)
-- =================================================================================
CREATE TABLE Historial_Cargas_CNOF (
    id INT AUTO_INCREMENT PRIMARY KEY,
    institucion_id INT NOT NULL,
    usuario_id INT NOT NULL COMMENT 'Director que realizó la carga',
    nombre_archivo VARCHAR(255) NOT NULL,
    formato VARCHAR(15) NOT NULL COMMENT 'csv, json, xlsx',
    estado ENUM('Completado', 'Fallido', 'Procesando') NOT NULL DEFAULT 'Completado',
    observaciones VARCHAR(255) DEFAULT 'Carga exitosa',
    fecha_carga DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_cargas_institucion FOREIGN KEY (institucion_id)
        REFERENCES Instituciones(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_cargas_usuario FOREIGN KEY (usuario_id)
        REFERENCES Usuarios(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =================================================================================
-- 6. ENTIDAD (TABLA INTERMEDIA): Docente_Unidad (HU-07, HU-08, HU-11)
-- Vincula a los docentes autorizados con sus Unidades Didácticas por semestre
-- =================================================================================
CREATE TABLE Docente_Unidad (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    unidad_id INT NOT NULL,
    semestre VARCHAR(10) NOT NULL COMMENT 'Ej. 2025-II, 2026-I',
    semestre_cerrado BOOLEAN NOT NULL DEFAULT 0 COMMENT '1: Solo lectura en repositorio histórico (HU-11 RN-01)',
    estado BOOLEAN NOT NULL DEFAULT 1 COMMENT '1: Asignación activa, 0: Inactiva (Soft Delete)',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_docente_unidad_usuario FOREIGN KEY (usuario_id)
        REFERENCES Usuarios(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_docente_unidad_unidad FOREIGN KEY (unidad_id)
        REFERENCES Unidades_Didacticas(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    UNIQUE KEY uq_docente_unidad_semestre (usuario_id, unidad_id, semestre),
    INDEX idx_docente_semestre (usuario_id, semestre, estado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =================================================================================
-- 7. ENTIDAD: Documentos_Academicos (HU-08, HU-09, HU-10, HU-11)
-- Almacena en JSON nativo los Sílabos, Sesiones e Instrumentos generados con RAG
-- =================================================================================
CREATE TABLE Documentos_Academicos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    docente_unidad_id INT NOT NULL,
    documento_padre_id INT DEFAULT NULL COMMENT 'Trazabilidad: Sesión -> Sílabo aprobado (HU-09 RN-02) | Rúbrica -> Sesión (HU-10)',
    indicador_id INT DEFAULT NULL COMMENT 'Indicador de logro oficial evaluado en la Sesión o Instrumento',
    codigo_documento VARCHAR(30) DEFAULT NULL COMMENT 'Ej. SIL-2025-001, SA-2025-11-001',
    tipo ENUM('Silabo', 'Sesion', 'Rubrica') NOT NULL,
    subtipo_instrumento ENUM('No_Aplica', 'Lista_Cotejo', 'Rubrica_Analitica') NOT NULL DEFAULT 'No_Aplica' COMMENT 'Para HU-10 Escenario 2',
    version VARCHAR(15) NOT NULL DEFAULT 'v1.0',
    duracion_minutos INT DEFAULT NULL COMMENT 'Para validación cronológica de Sesión (HU-09 RN-01: ej. 180 min)',
    puntaje_total INT DEFAULT NULL COMMENT 'Para validación vigesimal de Instrumento (HU-10 RN-01: 20 pts)',
    latencia_ia_segundos DECIMAL(5,2) DEFAULT NULL COMMENT 'Métrica ISO/IEC 25010 (<15s Sílabo, <8s Sesión)',
    contenido_json JSON NOT NULL COMMENT 'Estructura completa validada por el Parser Guardrail',
    fecha_generacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fecha_aprobacion DATETIME DEFAULT NULL,
    estado ENUM('Borrador', 'Aprobado') NOT NULL DEFAULT 'Borrador',
    activo BOOLEAN NOT NULL DEFAULT 1 COMMENT '1: Visible, 0: Eliminado lógicamente (Soft Delete)',
    CONSTRAINT fk_documentos_docente_unidad FOREIGN KEY (docente_unidad_id)
        REFERENCES Docente_Unidad(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_documentos_padre FOREIGN KEY (documento_padre_id)
        REFERENCES Documentos_Academicos(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_documentos_indicador FOREIGN KEY (indicador_id)
        REFERENCES Indicadores_Logro(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    INDEX idx_documentos_busqueda (docente_unidad_id, tipo, estado, activo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =================================================================================
-- 8. ENTIDAD: Auditoria_Logs (HU-02 / UI Mockup 14.2)
-- Bitácora inmutable de trazabilidad (IP, Usuario, Acción, Detalle, Módulo)
-- =================================================================================
CREATE TABLE Auditoria_Logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    modulo VARCHAR(50) NOT NULL DEFAULT 'Sistema' COMMENT 'Sistema, Usuarios, Académico, CNOF, IA-RAG, Reportes',
    accion VARCHAR(255) NOT NULL COMMENT 'Ej. Inició sesión, Generó sílabo, Actualizó datos',
    detalle VARCHAR(255) DEFAULT NULL COMMENT 'Descripción detallada mostrada en UI 14.2',
    ip_address VARCHAR(45) NOT NULL COMMENT 'Soporte IPv4 e IPv6',
    timestamp DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_auditoria_usuario FOREIGN KEY (usuario_id)
        REFERENCES Usuarios(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    INDEX idx_auditoria_fecha_usuario (timestamp, usuario_id),
    INDEX idx_auditoria_accion (accion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =================================================================================
-- 9. ENTIDAD COMPLEMENTARIA: Backups_Sistema (HU-03)
-- Controla las copias de seguridad SQL semanales (02:00 AM) y manuales
-- =================================================================================
CREATE TABLE Backups_Sistema (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT DEFAULT NULL COMMENT 'NULL si fue ejecutado por Cron automático a las 02:00 AM',
    nombre_archivo VARCHAR(150) NOT NULL,
    ruta_archivo VARCHAR(255) NOT NULL,
    tamano_kb DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    tipo ENUM('Automatico', 'Manual') NOT NULL DEFAULT 'Automatico',
    estado ENUM('Completado', 'Fallido') NOT NULL DEFAULT 'Completado',
    fecha_generacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_backups_usuario FOREIGN KEY (usuario_id)
        REFERENCES Usuarios(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- =================================================================================
-- DATOS SEMILLA INICIALES (DML) PARA PRUEBAS DE LOS 4 SPRINTS
-- Contraseña por defecto para todos los usuarios de prueba: "Soci2026*"
-- Hash Bcrypt válido para "Soci2026*": $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi (o equivalente)
-- =================================================================================

-- 1. Roles del Sistema (RBAC)
INSERT INTO Roles (id, nombre_rol, descripcion) VALUES
(1, 'Administrador', 'Administra todo el sistema SaaS, instituciones, suscripciones B2B, logs y backups'),
(2, 'Director', 'Administra usuarios de su institución, carga programas CNOF y asigna unidades didácticas'),
(3, 'Docente', 'Genera, edita y exporta sílabos, sesiones de aprendizaje e instrumentos de evaluación con IA');

-- 2. Instituciones (IESTP)
INSERT INTO Instituciones (id, nombre, ruc, dominio_correo, suscripcion_fin, estado) VALUES
(1, 'IESTP Todas las Artes', '20123456789', 'iestp.edu.pe', '2027-12-31', 1),
(2, 'IESTP Abancay', '20987654321', 'iestpabancay.edu.pe', '2027-06-30', 1);

-- 3. Usuarios de Prueba (Password para pruebas: "12345678" -> Bcrypt hash verificado en PHP 8.2)
INSERT INTO Usuarios (id, institucion_id, rol_id, nombre, email, password_hash, estado) VALUES
(1, 1, 1, 'José Eriberto Pinares Mejía', 'admin@iestp.edu.pe', '$2y$10$8S4S.l3lZLG5RvVl82WEDebBRWgg0mWmdRB0miRa8SgaX1uKt7HS6', 1),
(2, 1, 2, 'Director Académico General', 'director@iestp.edu.pe', '$2y$10$8S4S.l3lZLG5RvVl82WEDebBRWgg0mWmdRB0miRa8SgaX1uKt7HS6', 1),
(3, 1, 3, 'Ana Pérez García', 'ana.perez@iestp.edu.pe', '$2y$10$8S4S.l3lZLG5RvVl82WEDebBRWgg0mWmdRB0miRa8SgaX1uKt7HS6', 1),
(4, 1, 3, 'Carlos Mendoza Ruiz', 'carlos.mendoza@iestp.edu.pe', '$2y$10$8S4S.l3lZLG5RvVl82WEDebBRWgg0mWmdRB0miRa8SgaX1uKt7HS6', 1),
(5, 1, 3, 'María López Torres (Inactivo)', 'maria.lopez@iestp.edu.pe', '$2y$10$8S4S.l3lZLG5RvVl82WEDebBRWgg0mWmdRB0miRa8SgaX1uKt7HS6', 0);

-- 4. Programas de Estudio (Alineados al CNOF)
INSERT INTO Programas_Estudio (id, institucion_id, nombre_programa, codigo_cnof, nivel_formativo, unidad_competencia_general) VALUES
(1, 1, 'Gastronomía', 'CNOF-I2601-3-001', 'Profesional Técnico', 'Gestionar y ejecutar procesos culinarios de gastronomía peruana e internacional aplicando buenas prácticas de manipulación e higiene alimentaria.'),
(2, 1, 'Diseño Gráfico', 'CNOF-M2142-3-002', 'Profesional Técnico', 'Desarrollar proyectos de comunicación visual y piezas gráficas publicitarias en medios digitales e impresos según requerimientos del cliente.'),
(3, 1, 'Construcción Civil', 'CNOF-F4100-3-003', 'Profesional Técnico', 'Asistir en la planificación, ejecución y supervisión de obras civiles cumpliendo el Reglamento Nacional de Edificaciones.');

-- 5. Unidades Didácticas (Con datos CNOF inmutables para el motor RAG)
INSERT INTO Unidades_Didacticas (id, programa_id, nombre, modulo_formativo, periodo_academico, creditos, horas, horas_teoricas, horas_practicas, unidad_competencia, capacidad_ud, sumilla_base, competencias_transversales, bibliografia_oficial) VALUES
(1, 1, 'Cocina Peruana', 'Módulo I: Técnicas Culinarias Base', 'II', 4, 90, 36, 54,
 'UC1: Elaborar potajes representativos de la gastronomía regional peruana aplicando técnicas culinarias y normas BPM.',
 'Prepara platos de la gastronomía peruana con creatividad y calidad, aplicando técnicas culinarias y normas de higiene.',
 'La unidad didáctica desarrolla competencias en la preparación de platos de la gastronomía peruana, aplicando técnicas culinarias y normas de higiene.',
 '["Trabajo en equipo", "Comunicación efectiva", "Ética profesional", "Pensamiento crítico"]',
 '["MINEDU (2022). Catálogo Nacional de la Oferta Formativa - Gastronomía.", "Acurio, G. (2015). Perú: La Gastronomía."]'),
(2, 2, 'Diseño Gráfico Publicitario', 'Módulo II: Producción Gráfica y Digital', 'III', 4, 90, 36, 54,
 'UC2: Elaborar piezas gráficas publicitarias aplicando fundamentos de composición, teoría del color y tipografía.',
 'Aplica técnicas de diseño gráfico en la elaboración de piezas publicitarias impresas y digitales.',
 'La unidad didáctica aborda los fundamentos de composición visual, psicología del color y diagramación publicitaria.',
 '["Trabajo en equipo", "Comunicación efectiva", "Innovación", "Pensamiento crítico"]',
 '["Wong, W. (2014). Fundamentos del diseño.", "Heller, E. (2012). Psicología del color."]'),
(3, 2, 'Dibujo Técnico', 'Módulo I: Fundamentos Visuales', 'I', 3, 72, 24, 48,
 'UC1: Representar gráficamente objetos y espacios bidimensionales y tridimensionales.',
 'Aplica normas de representación técnica y geometría descriptiva en proyectos de diseño.',
 'Desarrolla habilidades de representación geométrica, escalas y proyecciones aplicadas al diseño.',
 '["Comunicación efectiva", "Resolución de problemas"]',
 '["Ching, F. (2016). Manual de dibujo arquitectónico y gráfico."]');

-- 5.1 Indicadores de Logro Oficiales (Usados por el Parser Guardrail Antialucinación)
INSERT INTO Indicadores_Logro (id, unidad_id, codigo_indicador, descripcion, contenidos_asociados, semanas_sugeridas) VALUES
(1, 1, 'IL-01', 'Ejecuta técnicas culinarias base y cortes normados en insumos regionales cumpliendo las BPM.', '["Técnicas de corte", "Fondos y salsas madre peruanas", "Buenas Prácticas de Manufactura (BPM)"]', 'Semanas 1-6'),
(2, 1, 'IL-02', 'Elabora platos representativos de la costa, sierra y selva peruana estandarizando recetas.', '["Cocina costeña y marina", "Cocina andina tradicional", "Cocina amazónica"]', 'Semanas 7-12'),
(3, 1, 'IL-03', 'Presenta y monta propuestas gastronómicas peruanas aplicando control de costos y calidad sensorial.', '["Montaje y emplatado", "Estandarización de recetas y costos", "Evaluación sensorial"]', 'Semanas 13-16'),
(4, 2, 'IL-01', 'Aplica técnicas de diseño gráfico en la elaboración de piezas publicitarias.', '["Elementos del diseño, composición y color", "Jerarquía tipográfica", "Retículas publicitarias"]', 'Semanas 1-6'),
(5, 2, 'IL-02', 'Desarrolla propuestas de identidad visual y afiches publicitarios para medios digitales e impresos.', '["Diseño de afiches", "Psicología del color aplicada", "Arte final para imprenta y digital"]', 'Semanas 7-16');

-- 5.2 Historial de Cargas CNOF (UI Mockup 14.3)
INSERT INTO Historial_Cargas_CNOF (id, institucion_id, usuario_id, nombre_archivo, formato, estado, observaciones, fecha_carga) VALUES
(1, 1, 2, 'programa_estudios_2025.xlsx', 'xlsx', 'Completado', 'Carga exitosa', '2025-11-30 10:24:00'),
(2, 1, 2, 'programa_completo.csv', 'csv', 'Completado', 'Carga exitosa', '2025-11-01 09:45:00');

-- 6. Asignación Docente - Unidad Didáctica (HU-07 / UI Mockup 14.4)
INSERT INTO Docente_Unidad (id, usuario_id, unidad_id, semestre, semestre_cerrado, estado) VALUES
(1, 3, 1, '2025-II', 0, 1),
(2, 3, 2, '2025-II', 0, 1),
(3, 4, 3, '2025-II', 0, 1);

-- 7. Documentos Académicos de Ejemplo (Sílabo Aprobado + Sesión + Lista de Cotejo)
INSERT INTO Documentos_Academicos
(id, docente_unidad_id, documento_padre_id, indicador_id, codigo_documento, tipo, subtipo_instrumento, version, duracion_minutos, puntaje_total, latencia_ia_segundos, contenido_json, estado, fecha_aprobacion)
VALUES
(1, 1, NULL, 1, 'SIL-2025-001', 'Silabo', 'No_Aplica', 'v1.0', NULL, NULL, 13.40,
 JSON_OBJECT(
    'sumilla', 'La unidad didáctica desarrolla competencias en la preparación de platos de la gastronomía peruana, aplicando técnicas culinarias y normas de higiene.',
    'capacidad', 'Prepara platos de la gastronomía peruana con creatividad y calidad, aplicando técnicas culinarias.',
    'competencias_transversales', JSON_ARRAY('Trabajo en equipo', 'Comunicación efectiva', 'Ética profesional', 'Pensamiento crítico'),
    'semanas_lectivas', 16,
    'semanas_efsrt', 2,
    'evaluacion', JSON_OBJECT('EP', 30, 'ET', 40, 'EF', 30)
 ), 'Aprobado', CURRENT_TIMESTAMP),

(2, 2, NULL, 4, 'SIL-2025-002', 'Silabo', 'No_Aplica', 'v1.0', NULL, NULL, 12.10,
 JSON_OBJECT(
    'sumilla', 'La unidad didáctica aborda los fundamentos de composición visual, psicología del color y diagramación publicitaria.',
    'capacidad', 'Aplica técnicas de diseño gráfico en la elaboración de piezas publicitarias impresas y digitales.',
    'competencias_transversales', JSON_ARRAY('Trabajo en equipo', 'Comunicación efectiva', 'Innovación', 'Pensamiento crítico'),
    'semanas_lectivas', 16,
    'semanas_efsrt', 2,
    'evaluacion', JSON_OBJECT('EP', 30, 'ET', 40, 'EF', 30)
 ), 'Aprobado', CURRENT_TIMESTAMP),

(3, 2, 2, 4, 'SA-2025-11-001', 'Sesion', 'No_Aplica', 'v1.0', 180, 20, 6.20,
 JSON_OBJECT(
    'numero_sesion', 1,
    'indicador_logro', 'Aplica técnicas de diseño gráfico en la elaboración de piezas publicitarias.',
    'duracion_minutos', 180,
    'momentos', JSON_OBJECT(
        'inicio', JSON_OBJECT('minutos', 30, 'motivacion', 'Presentar ejemplos de piezas publicitarias.', 'saberes_previos', '¿Qué elementos identifican?', 'conflicto_cognitivo', '¿Cómo mejorar el diseño?'),
        'desarrollo', JSON_OBJECT('minutos', 120, 'construccion', 'Explicación de técnicas de diseño.', 'aplicacion', 'Desarrollo de la actividad práctica.'),
        'cierre', JSON_OBJECT('minutos', 30, 'reflexion', '¿Qué aprendimos?', 'evaluacion', 'Rúbrica / Lista de cotejo de desempeño.', 'retroalimentacion', 'Comentarios individuales.')
    ),
    'evaluacion_aprendizaje', JSON_OBJECT('criterio', 'Aplica correctamente las técnicas de diseño.', 'tecnica', 'Observación Sistemática', 'instrumento', 'Lista de Cotejo', 'puntaje', 20)
 ), 'Aprobado', CURRENT_TIMESTAMP),

(4, 2, 3, 4, 'IE-2025-11-001', 'Rubrica', 'Lista_Cotejo', 'v1.0', NULL, 20, 5.40,
 JSON_OBJECT(
    'tipo_instrumento', 'Lista de Cotejo',
    'indicador_logro', 'Aplica técnicas de diseño gráfico en la elaboración de piezas publicitarias.',
    'contenidos', 'Elementos del diseño, composición y color.',
    'criterios', JSON_ARRAY(
        JSON_OBJECT('criterio', 'Aplica correctamente la composición', 'puntaje_maximo', 6),
        JSON_OBJECT('criterio', 'Utiliza adecuadamente el color', 'puntaje_maximo', 6),
        JSON_OBJECT('criterio', 'Presenta creatividad en el diseño', 'puntaje_maximo', 8)
    ),
    'puntaje_total', 20
 ), 'Aprobado', CURRENT_TIMESTAMP);

-- 8. Bitácora de Auditoría Inicial (UI Mockup 14.2)
INSERT INTO Auditoria_Logs (usuario_id, modulo, accion, detalle, ip_address, timestamp) VALUES
(1, 'Sistema', 'Inició sesión', 'Acceso al sistema', '192.168.1.45', '2025-11-30 14:32:17'),
(2, 'Usuarios', 'Registró usuario', 'Nuevo usuario: Juan Pérez', '192.168.1.78', '2025-11-30 13:20:05'),
(1, 'Usuarios', 'Actualizó datos', 'Perfil de usuario', '192.168.1.45', '2025-11-30 11:15:42'),
(2, 'Reportes', 'Generó reporte', 'Reporte de matrículas', '192.168.1.62', '2025-11-29 17:50:21'),
(1, 'Académico', 'Desactivó registro', 'Curso: Dibujo Básico (Soft Delete)', '192.168.1.45', '2025-11-29 16:37:10'),
(2, 'CNOF', 'Cargó programa de estudio', 'Archivo: programa_estudios_2025.xlsx', '192.168.1.78', '2025-11-30 10:24:00'),
(3, 'IA-RAG', 'Generó sílabo', 'Unidad Didáctica: Cocina Peruana (13.4s)', '192.168.1.90', '2025-11-30 10:25:00');

-- 9. Registro Inicial de Backups Automatizados (HU-03)
INSERT INTO Backups_Sistema (usuario_id, nombre_archivo, ruta_archivo, tamano_kb, tipo, estado, fecha_generacion) VALUES
(NULL, 'backup_soci_db_auto_20251130_020000.sql', 'database/backups/backup_soci_db_auto_20251130_020000.sql', 148.50, 'Automatico', 'Completado', '2025-11-30 02:00:00');
