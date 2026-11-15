-- =====================================================================
-- BACKUP OFICIAL SISTEMA DE ORQUESTACIÓN CURRICULAR INTELIGENTE (SOCI)
-- BASE DE DATOS: soci_db (CHARSET: utf8mb4 / COLLATE: utf8mb4_unicode_ci)
-- TIPO DE RESPALDO: Automatico
-- FECHA DE GENERACIÓN: 2026-11-14 22:10:07
-- =====================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------
-- Estructura de tabla para `Auditoria_Logs`
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `Auditoria_Logs`;
CREATE TABLE `Auditoria_Logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `usuario_id` int NOT NULL,
  `modulo` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Sistema' COMMENT 'Sistema, Usuarios, Académico, CNOF, IA-RAG, Reportes',
  `accion` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Ej. Inició sesión, Generó sílabo, Actualizó datos',
  `detalle` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Descripción detallada mostrada en UI 14.2',
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Soporte IPv4 e IPv6',
  `timestamp` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_auditoria_usuario` (`usuario_id`),
  KEY `idx_auditoria_fecha_usuario` (`timestamp`,`usuario_id`),
  KEY `idx_auditoria_accion` (`accion`),
  CONSTRAINT `fk_auditoria_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `Usuarios` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcado de datos para la tabla `Auditoria_Logs` (24 registros)
INSERT INTO `Auditoria_Logs` (`id`, `usuario_id`, `modulo`, `accion`, `detalle`, `ip_address`, `timestamp`) VALUES ('1', '1', 'Sistema', 'Inició sesión', 'Acceso al sistema', '192.168.1.45', '2025-11-30 14:32:17');
INSERT INTO `Auditoria_Logs` (`id`, `usuario_id`, `modulo`, `accion`, `detalle`, `ip_address`, `timestamp`) VALUES ('2', '2', 'Usuarios', 'Registró usuario', 'Nuevo usuario: Juan Pérez', '192.168.1.78', '2025-11-30 13:20:05');
INSERT INTO `Auditoria_Logs` (`id`, `usuario_id`, `modulo`, `accion`, `detalle`, `ip_address`, `timestamp`) VALUES ('3', '1', 'Usuarios', 'Actualizó datos', 'Perfil de usuario', '192.168.1.45', '2025-11-30 11:15:42');
INSERT INTO `Auditoria_Logs` (`id`, `usuario_id`, `modulo`, `accion`, `detalle`, `ip_address`, `timestamp`) VALUES ('4', '2', 'Reportes', 'Generó reporte', 'Reporte de matrículas', '192.168.1.62', '2025-11-29 17:50:21');
INSERT INTO `Auditoria_Logs` (`id`, `usuario_id`, `modulo`, `accion`, `detalle`, `ip_address`, `timestamp`) VALUES ('5', '1', 'Académico', 'Desactivó registro', 'Curso: Dibujo Básico (Soft Delete)', '192.168.1.45', '2025-11-29 16:37:10');
INSERT INTO `Auditoria_Logs` (`id`, `usuario_id`, `modulo`, `accion`, `detalle`, `ip_address`, `timestamp`) VALUES ('6', '2', 'CNOF', 'Cargó programa de estudio', 'Archivo: programa_estudios_2025.xlsx', '192.168.1.78', '2025-11-30 10:24:00');
INSERT INTO `Auditoria_Logs` (`id`, `usuario_id`, `modulo`, `accion`, `detalle`, `ip_address`, `timestamp`) VALUES ('7', '3', 'IA-RAG', 'Generó sílabo', 'Unidad Didáctica: Cocina Peruana (13.4s)', '192.168.1.90', '2025-11-30 10:25:00');
INSERT INTO `Auditoria_Logs` (`id`, `usuario_id`, `modulo`, `accion`, `detalle`, `ip_address`, `timestamp`) VALUES ('8', '1', 'Sistema', 'Generó backup SQL', 'Respaldo Automatico: backup_soci_db_auto_20261114_220747.sql (32.25 KB)', '127.0.0.1', '2026-11-14 22:07:47');
INSERT INTO `Auditoria_Logs` (`id`, `usuario_id`, `modulo`, `accion`, `detalle`, `ip_address`, `timestamp`) VALUES ('9', '5', 'Sistema', 'Acceso bloqueado (Usuario Inactivo)', 'Intento de acceso con cuenta inactiva: maria.lopez@iestp.edu.pe', '127.0.0.1', '2026-11-14 22:08:29');
INSERT INTO `Auditoria_Logs` (`id`, `usuario_id`, `modulo`, `accion`, `detalle`, `ip_address`, `timestamp`) VALUES ('10', '3', 'Sistema', 'Inició sesión', 'Acceso al sistema con rol Docente', '127.0.0.1', '2026-11-14 22:08:29');
INSERT INTO `Auditoria_Logs` (`id`, `usuario_id`, `modulo`, `accion`, `detalle`, `ip_address`, `timestamp`) VALUES ('11', '3', 'Sistema', 'Acceso denegado RBAC', 'Intento de acceso a ruta no autorizada para el rol Docente: /admin/auditoria', '127.0.0.1', '2026-11-14 22:08:29');
INSERT INTO `Auditoria_Logs` (`id`, `usuario_id`, `modulo`, `accion`, `detalle`, `ip_address`, `timestamp`) VALUES ('12', '1', 'Sistema', 'Inició sesión', 'Acceso al sistema con rol Administrador', '127.0.0.1', '2026-11-14 22:08:29');
INSERT INTO `Auditoria_Logs` (`id`, `usuario_id`, `modulo`, `accion`, `detalle`, `ip_address`, `timestamp`) VALUES ('13', '1', 'Auditoría', 'Exportó bitácora', 'Exportación de bitácora en formato CSV (12 registros)', '127.0.0.1', '2026-11-14 22:08:29');
INSERT INTO `Auditoria_Logs` (`id`, `usuario_id`, `modulo`, `accion`, `detalle`, `ip_address`, `timestamp`) VALUES ('14', '5', 'Sistema', 'Acceso bloqueado (Usuario Inactivo)', 'Intento de acceso con cuenta inactiva: maria.lopez@iestp.edu.pe', '127.0.0.1', '2026-11-14 22:09:31');
INSERT INTO `Auditoria_Logs` (`id`, `usuario_id`, `modulo`, `accion`, `detalle`, `ip_address`, `timestamp`) VALUES ('15', '3', 'Sistema', 'Inició sesión', 'Acceso al sistema con rol Docente', '127.0.0.1', '2026-11-14 22:09:31');
INSERT INTO `Auditoria_Logs` (`id`, `usuario_id`, `modulo`, `accion`, `detalle`, `ip_address`, `timestamp`) VALUES ('16', '3', 'Sistema', 'Acceso denegado RBAC', 'Intento de acceso a ruta no autorizada para el rol Docente: /admin/auditoria', '127.0.0.1', '2026-11-14 22:09:31');
INSERT INTO `Auditoria_Logs` (`id`, `usuario_id`, `modulo`, `accion`, `detalle`, `ip_address`, `timestamp`) VALUES ('17', '1', 'Sistema', 'Inició sesión', 'Acceso al sistema con rol Administrador', '127.0.0.1', '2026-11-14 22:09:31');
INSERT INTO `Auditoria_Logs` (`id`, `usuario_id`, `modulo`, `accion`, `detalle`, `ip_address`, `timestamp`) VALUES ('18', '1', 'Auditoría', 'Exportó bitácora', 'Exportación de bitácora en formato CSV (17 registros)', '127.0.0.1', '2026-11-14 22:09:31');
INSERT INTO `Auditoria_Logs` (`id`, `usuario_id`, `modulo`, `accion`, `detalle`, `ip_address`, `timestamp`) VALUES ('19', '5', 'Sistema', 'Acceso bloqueado (Usuario Inactivo)', 'Intento de acceso con cuenta inactiva: maria.lopez@iestp.edu.pe', '127.0.0.1', '2026-11-14 22:10:07');
INSERT INTO `Auditoria_Logs` (`id`, `usuario_id`, `modulo`, `accion`, `detalle`, `ip_address`, `timestamp`) VALUES ('20', '3', 'Sistema', 'Inició sesión', 'Acceso al sistema con rol Docente', '127.0.0.1', '2026-11-14 22:10:07');
INSERT INTO `Auditoria_Logs` (`id`, `usuario_id`, `modulo`, `accion`, `detalle`, `ip_address`, `timestamp`) VALUES ('21', '3', 'Sistema', 'Acceso denegado RBAC', 'Intento de acceso a ruta no autorizada para el rol Docente: /admin/auditoria', '127.0.0.1', '2026-11-14 22:10:07');
INSERT INTO `Auditoria_Logs` (`id`, `usuario_id`, `modulo`, `accion`, `detalle`, `ip_address`, `timestamp`) VALUES ('22', '1', 'Sistema', 'Inició sesión', 'Acceso al sistema con rol Administrador', '127.0.0.1', '2026-11-14 22:10:07');
INSERT INTO `Auditoria_Logs` (`id`, `usuario_id`, `modulo`, `accion`, `detalle`, `ip_address`, `timestamp`) VALUES ('23', '1', 'Auditoría', 'Exportó bitácora', 'Exportación de bitácora en formato CSV (22 registros)', '127.0.0.1', '2026-11-14 22:10:07');
INSERT INTO `Auditoria_Logs` (`id`, `usuario_id`, `modulo`, `accion`, `detalle`, `ip_address`, `timestamp`) VALUES ('24', '1', 'Sistema', 'Generó backup SQL', 'Respaldo Manual: backup_soci_db_manual_20261114_221007.sql (36.63 KB)', '127.0.0.1', '2026-11-14 22:10:07');

-- ---------------------------------------------------------------------
-- Estructura de tabla para `Backups_Sistema`
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `Backups_Sistema`;
CREATE TABLE `Backups_Sistema` (
  `id` int NOT NULL AUTO_INCREMENT,
  `usuario_id` int DEFAULT NULL COMMENT 'NULL si fue ejecutado por Cron automático a las 02:00 AM',
  `nombre_archivo` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ruta_archivo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tamano_kb` decimal(10,2) NOT NULL DEFAULT '0.00',
  `tipo` enum('Automatico','Manual') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Automatico',
  `estado` enum('Completado','Fallido') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Completado',
  `fecha_generacion` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_backups_usuario` (`usuario_id`),
  CONSTRAINT `fk_backups_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `Usuarios` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcado de datos para la tabla `Backups_Sistema` (3 registros)
INSERT INTO `Backups_Sistema` (`id`, `usuario_id`, `nombre_archivo`, `ruta_archivo`, `tamano_kb`, `tipo`, `estado`, `fecha_generacion`) VALUES ('1', NULL, 'backup_soci_db_auto_20251130_020000.sql', 'database/backups/backup_soci_db_auto_20251130_020000.sql', '148.50', 'Automatico', 'Completado', '2025-11-30 02:00:00');
INSERT INTO `Backups_Sistema` (`id`, `usuario_id`, `nombre_archivo`, `ruta_archivo`, `tamano_kb`, `tipo`, `estado`, `fecha_generacion`) VALUES ('2', NULL, 'backup_soci_db_auto_20261114_220747.sql', 'database/backups/backup_soci_db_auto_20261114_220747.sql', '32.25', 'Automatico', 'Completado', '2026-11-14 22:07:47');
INSERT INTO `Backups_Sistema` (`id`, `usuario_id`, `nombre_archivo`, `ruta_archivo`, `tamano_kb`, `tipo`, `estado`, `fecha_generacion`) VALUES ('3', '1', 'backup_soci_db_manual_20261114_221007.sql', 'database/backups/backup_soci_db_manual_20261114_221007.sql', '36.63', 'Manual', 'Completado', '2026-11-14 22:10:07');

-- ---------------------------------------------------------------------
-- Estructura de tabla para `Docente_Unidad`
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `Docente_Unidad`;
CREATE TABLE `Docente_Unidad` (
  `id` int NOT NULL AUTO_INCREMENT,
  `usuario_id` int NOT NULL,
  `unidad_id` int NOT NULL,
  `semestre` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Ej. 2025-II, 2026-I',
  `semestre_cerrado` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1: Solo lectura en repositorio histórico (HU-11 RN-01)',
  `estado` tinyint(1) NOT NULL DEFAULT '1' COMMENT '1: Asignación activa, 0: Inactiva (Soft Delete)',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_docente_unidad_semestre` (`usuario_id`,`unidad_id`,`semestre`),
  KEY `fk_docente_unidad_unidad` (`unidad_id`),
  KEY `idx_docente_semestre` (`usuario_id`,`semestre`,`estado`),
  CONSTRAINT `fk_docente_unidad_unidad` FOREIGN KEY (`unidad_id`) REFERENCES `Unidades_Didacticas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_docente_unidad_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `Usuarios` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcado de datos para la tabla `Docente_Unidad` (3 registros)
INSERT INTO `Docente_Unidad` (`id`, `usuario_id`, `unidad_id`, `semestre`, `semestre_cerrado`, `estado`, `created_at`) VALUES ('1', '3', '1', '2025-II', '0', '1', '2026-11-14 22:07:00');
INSERT INTO `Docente_Unidad` (`id`, `usuario_id`, `unidad_id`, `semestre`, `semestre_cerrado`, `estado`, `created_at`) VALUES ('2', '3', '2', '2025-II', '0', '1', '2026-11-14 22:07:00');
INSERT INTO `Docente_Unidad` (`id`, `usuario_id`, `unidad_id`, `semestre`, `semestre_cerrado`, `estado`, `created_at`) VALUES ('3', '4', '3', '2025-II', '0', '1', '2026-11-14 22:07:00');

-- ---------------------------------------------------------------------
-- Estructura de tabla para `Documentos_Academicos`
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `Documentos_Academicos`;
CREATE TABLE `Documentos_Academicos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `docente_unidad_id` int NOT NULL,
  `documento_padre_id` int DEFAULT NULL COMMENT 'Trazabilidad: Sesión -> Sílabo aprobado (HU-09 RN-02) | Rúbrica -> Sesión (HU-10)',
  `indicador_id` int DEFAULT NULL COMMENT 'Indicador de logro oficial evaluado en la Sesión o Instrumento',
  `codigo_documento` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Ej. SIL-2025-001, SA-2025-11-001',
  `tipo` enum('Silabo','Sesion','Rubrica') COLLATE utf8mb4_unicode_ci NOT NULL,
  `subtipo_instrumento` enum('No_Aplica','Lista_Cotejo','Rubrica_Analitica') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'No_Aplica' COMMENT 'Para HU-10 Escenario 2',
  `version` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'v1.0',
  `duracion_minutos` int DEFAULT NULL COMMENT 'Para validación cronológica de Sesión (HU-09 RN-01: ej. 180 min)',
  `puntaje_total` int DEFAULT NULL COMMENT 'Para validación vigesimal de Instrumento (HU-10 RN-01: 20 pts)',
  `latencia_ia_segundos` decimal(5,2) DEFAULT NULL COMMENT 'Métrica ISO/IEC 25010 (<15s Sílabo, <8s Sesión)',
  `contenido_json` json NOT NULL COMMENT 'Estructura completa validada por el Parser Guardrail',
  `fecha_generacion` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `fecha_aprobacion` datetime DEFAULT NULL,
  `estado` enum('Borrador','Aprobado') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Borrador',
  `activo` tinyint(1) NOT NULL DEFAULT '1' COMMENT '1: Visible, 0: Eliminado lógicamente (Soft Delete)',
  PRIMARY KEY (`id`),
  KEY `fk_documentos_padre` (`documento_padre_id`),
  KEY `fk_documentos_indicador` (`indicador_id`),
  KEY `idx_documentos_busqueda` (`docente_unidad_id`,`tipo`,`estado`,`activo`),
  CONSTRAINT `fk_documentos_docente_unidad` FOREIGN KEY (`docente_unidad_id`) REFERENCES `Docente_Unidad` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_documentos_indicador` FOREIGN KEY (`indicador_id`) REFERENCES `Indicadores_Logro` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_documentos_padre` FOREIGN KEY (`documento_padre_id`) REFERENCES `Documentos_Academicos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcado de datos para la tabla `Documentos_Academicos` (4 registros)
INSERT INTO `Documentos_Academicos` (`id`, `docente_unidad_id`, `documento_padre_id`, `indicador_id`, `codigo_documento`, `tipo`, `subtipo_instrumento`, `version`, `duracion_minutos`, `puntaje_total`, `latencia_ia_segundos`, `contenido_json`, `fecha_generacion`, `fecha_aprobacion`, `estado`, `activo`) VALUES ('1', '1', NULL, '1', 'SIL-2025-001', 'Silabo', 'No_Aplica', 'v1.0', NULL, NULL, '13.40', '{\"sumilla\": \"La unidad didáctica desarrolla competencias en la preparación de platos de la gastronomía peruana, aplicando técnicas culinarias y normas de higiene.\", \"capacidad\": \"Prepara platos de la gastronomía peruana con creatividad y calidad, aplicando técnicas culinarias.\", \"evaluacion\": {\"EF\": 30, \"EP\": 30, \"ET\": 40}, \"semanas_efsrt\": 2, \"semanas_lectivas\": 16, \"competencias_transversales\": [\"Trabajo en equipo\", \"Comunicación efectiva\", \"Ética profesional\", \"Pensamiento crítico\"]}', '2026-11-14 22:07:00', '2026-11-14 22:07:00', 'Aprobado', '1');
INSERT INTO `Documentos_Academicos` (`id`, `docente_unidad_id`, `documento_padre_id`, `indicador_id`, `codigo_documento`, `tipo`, `subtipo_instrumento`, `version`, `duracion_minutos`, `puntaje_total`, `latencia_ia_segundos`, `contenido_json`, `fecha_generacion`, `fecha_aprobacion`, `estado`, `activo`) VALUES ('2', '2', NULL, '4', 'SIL-2025-002', 'Silabo', 'No_Aplica', 'v1.0', NULL, NULL, '12.10', '{\"sumilla\": \"La unidad didáctica aborda los fundamentos de composición visual, psicología del color y diagramación publicitaria.\", \"capacidad\": \"Aplica técnicas de diseño gráfico en la elaboración de piezas publicitarias impresas y digitales.\", \"evaluacion\": {\"EF\": 30, \"EP\": 30, \"ET\": 40}, \"semanas_efsrt\": 2, \"semanas_lectivas\": 16, \"competencias_transversales\": [\"Trabajo en equipo\", \"Comunicación efectiva\", \"Innovación\", \"Pensamiento crítico\"]}', '2026-11-14 22:07:00', '2026-11-14 22:07:00', 'Aprobado', '1');
INSERT INTO `Documentos_Academicos` (`id`, `docente_unidad_id`, `documento_padre_id`, `indicador_id`, `codigo_documento`, `tipo`, `subtipo_instrumento`, `version`, `duracion_minutos`, `puntaje_total`, `latencia_ia_segundos`, `contenido_json`, `fecha_generacion`, `fecha_aprobacion`, `estado`, `activo`) VALUES ('3', '2', '2', '4', 'SA-2025-11-001', 'Sesion', 'No_Aplica', 'v1.0', '180', '20', '6.20', '{\"momentos\": {\"cierre\": {\"minutos\": 30, \"reflexion\": \"¿Qué aprendimos?\", \"evaluacion\": \"Rúbrica / Lista de cotejo de desempeño.\", \"retroalimentacion\": \"Comentarios individuales.\"}, \"inicio\": {\"minutos\": 30, \"motivacion\": \"Presentar ejemplos de piezas publicitarias.\", \"saberes_previos\": \"¿Qué elementos identifican?\", \"conflicto_cognitivo\": \"¿Cómo mejorar el diseño?\"}, \"desarrollo\": {\"minutos\": 120, \"aplicacion\": \"Desarrollo de la actividad práctica.\", \"construccion\": \"Explicación de técnicas de diseño.\"}}, \"numero_sesion\": 1, \"indicador_logro\": \"Aplica técnicas de diseño gráfico en la elaboración de piezas publicitarias.\", \"duracion_minutos\": 180, \"evaluacion_aprendizaje\": {\"puntaje\": 20, \"tecnica\": \"Observación Sistemática\", \"criterio\": \"Aplica correctamente las técnicas de diseño.\", \"instrumento\": \"Lista de Cotejo\"}}', '2026-11-14 22:07:00', '2026-11-14 22:07:00', 'Aprobado', '1');
INSERT INTO `Documentos_Academicos` (`id`, `docente_unidad_id`, `documento_padre_id`, `indicador_id`, `codigo_documento`, `tipo`, `subtipo_instrumento`, `version`, `duracion_minutos`, `puntaje_total`, `latencia_ia_segundos`, `contenido_json`, `fecha_generacion`, `fecha_aprobacion`, `estado`, `activo`) VALUES ('4', '2', '3', '4', 'IE-2025-11-001', 'Rubrica', 'Lista_Cotejo', 'v1.0', NULL, '20', '5.40', '{\"criterios\": [{\"criterio\": \"Aplica correctamente la composición\", \"puntaje_maximo\": 6}, {\"criterio\": \"Utiliza adecuadamente el color\", \"puntaje_maximo\": 6}, {\"criterio\": \"Presenta creatividad en el diseño\", \"puntaje_maximo\": 8}], \"contenidos\": \"Elementos del diseño, composición y color.\", \"puntaje_total\": 20, \"indicador_logro\": \"Aplica técnicas de diseño gráfico en la elaboración de piezas publicitarias.\", \"tipo_instrumento\": \"Lista de Cotejo\"}', '2026-11-14 22:07:00', '2026-11-14 22:07:00', 'Aprobado', '1');

-- ---------------------------------------------------------------------
-- Estructura de tabla para `Historial_Cargas_CNOF`
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `Historial_Cargas_CNOF`;
CREATE TABLE `Historial_Cargas_CNOF` (
  `id` int NOT NULL AUTO_INCREMENT,
  `institucion_id` int NOT NULL,
  `usuario_id` int NOT NULL COMMENT 'Director que realizó la carga',
  `nombre_archivo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `formato` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'csv, json, xlsx',
  `estado` enum('Completado','Fallido','Procesando') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Completado',
  `observaciones` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'Carga exitosa',
  `fecha_carga` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_cargas_institucion` (`institucion_id`),
  KEY `fk_cargas_usuario` (`usuario_id`),
  CONSTRAINT `fk_cargas_institucion` FOREIGN KEY (`institucion_id`) REFERENCES `Instituciones` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_cargas_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `Usuarios` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcado de datos para la tabla `Historial_Cargas_CNOF` (2 registros)
INSERT INTO `Historial_Cargas_CNOF` (`id`, `institucion_id`, `usuario_id`, `nombre_archivo`, `formato`, `estado`, `observaciones`, `fecha_carga`) VALUES ('1', '1', '2', 'programa_estudios_2025.xlsx', 'xlsx', 'Completado', 'Carga exitosa', '2025-11-30 10:24:00');
INSERT INTO `Historial_Cargas_CNOF` (`id`, `institucion_id`, `usuario_id`, `nombre_archivo`, `formato`, `estado`, `observaciones`, `fecha_carga`) VALUES ('2', '1', '2', 'programa_completo.csv', 'csv', 'Completado', 'Carga exitosa', '2025-11-01 09:45:00');

-- ---------------------------------------------------------------------
-- Estructura de tabla para `Indicadores_Logro`
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `Indicadores_Logro`;
CREATE TABLE `Indicadores_Logro` (
  `id` int NOT NULL AUTO_INCREMENT,
  `unidad_id` int NOT NULL,
  `codigo_indicador` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Ej. IL-01, IL-02',
  `descripcion` text COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Texto oficial inmutable validado por el Guardrail IA',
  `contenidos_asociados` json DEFAULT NULL COMMENT 'Contenidos conceptuales/procedimentales oficiales del CNOF',
  `semanas_sugeridas` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Ej. Semanas 1-4',
  `estado` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_unidad_codigo_indicador` (`unidad_id`,`codigo_indicador`),
  KEY `idx_indicadores_unidad` (`unidad_id`,`estado`),
  CONSTRAINT `fk_indicadores_unidad` FOREIGN KEY (`unidad_id`) REFERENCES `Unidades_Didacticas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcado de datos para la tabla `Indicadores_Logro` (5 registros)
INSERT INTO `Indicadores_Logro` (`id`, `unidad_id`, `codigo_indicador`, `descripcion`, `contenidos_asociados`, `semanas_sugeridas`, `estado`, `created_at`) VALUES ('1', '1', 'IL-01', 'Ejecuta técnicas culinarias base y cortes normados en insumos regionales cumpliendo las BPM.', '[\"Técnicas de corte\", \"Fondos y salsas madre peruanas\", \"Buenas Prácticas de Manufactura (BPM)\"]', 'Semanas 1-6', '1', '2026-11-14 22:07:00');
INSERT INTO `Indicadores_Logro` (`id`, `unidad_id`, `codigo_indicador`, `descripcion`, `contenidos_asociados`, `semanas_sugeridas`, `estado`, `created_at`) VALUES ('2', '1', 'IL-02', 'Elabora platos representativos de la costa, sierra y selva peruana estandarizando recetas.', '[\"Cocina costeña y marina\", \"Cocina andina tradicional\", \"Cocina amazónica\"]', 'Semanas 7-12', '1', '2026-11-14 22:07:00');
INSERT INTO `Indicadores_Logro` (`id`, `unidad_id`, `codigo_indicador`, `descripcion`, `contenidos_asociados`, `semanas_sugeridas`, `estado`, `created_at`) VALUES ('3', '1', 'IL-03', 'Presenta y monta propuestas gastronómicas peruanas aplicando control de costos y calidad sensorial.', '[\"Montaje y emplatado\", \"Estandarización de recetas y costos\", \"Evaluación sensorial\"]', 'Semanas 13-16', '1', '2026-11-14 22:07:00');
INSERT INTO `Indicadores_Logro` (`id`, `unidad_id`, `codigo_indicador`, `descripcion`, `contenidos_asociados`, `semanas_sugeridas`, `estado`, `created_at`) VALUES ('4', '2', 'IL-01', 'Aplica técnicas de diseño gráfico en la elaboración de piezas publicitarias.', '[\"Elementos del diseño, composición y color\", \"Jerarquía tipográfica\", \"Retículas publicitarias\"]', 'Semanas 1-6', '1', '2026-11-14 22:07:00');
INSERT INTO `Indicadores_Logro` (`id`, `unidad_id`, `codigo_indicador`, `descripcion`, `contenidos_asociados`, `semanas_sugeridas`, `estado`, `created_at`) VALUES ('5', '2', 'IL-02', 'Desarrolla propuestas de identidad visual y afiches publicitarios para medios digitales e impresos.', '[\"Diseño de afiches\", \"Psicología del color aplicada\", \"Arte final para imprenta y digital\"]', 'Semanas 7-16', '1', '2026-11-14 22:07:00');

-- ---------------------------------------------------------------------
-- Estructura de tabla para `Instituciones`
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `Instituciones`;
CREATE TABLE `Instituciones` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ruc` varchar(11) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dominio_correo` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'iestptodaslasartes.edu.pe',
  `logo_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `suscripcion_fin` date NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1' COMMENT '1: Activo, 0: Inactivo (Soft Delete / Bloqueo B2B)',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ruc` (`ruc`),
  KEY `idx_instituciones_estado_suscripcion` (`estado`,`suscripcion_fin`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcado de datos para la tabla `Instituciones` (2 registros)
INSERT INTO `Instituciones` (`id`, `nombre`, `ruc`, `dominio_correo`, `logo_url`, `suscripcion_fin`, `estado`, `created_at`, `updated_at`) VALUES ('1', 'IESTP Todas las Artes', '20123456789', 'iestp.edu.pe', NULL, '2027-12-31', '1', '2026-11-14 22:07:00', '2026-11-14 22:07:00');
INSERT INTO `Instituciones` (`id`, `nombre`, `ruc`, `dominio_correo`, `logo_url`, `suscripcion_fin`, `estado`, `created_at`, `updated_at`) VALUES ('2', 'IESTP Abancay', '20987654321', 'iestpabancay.edu.pe', NULL, '2027-06-30', '1', '2026-11-14 22:07:00', '2026-11-14 22:07:00');

-- ---------------------------------------------------------------------
-- Estructura de tabla para `Programas_Estudio`
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `Programas_Estudio`;
CREATE TABLE `Programas_Estudio` (
  `id` int NOT NULL AUTO_INCREMENT,
  `institucion_id` int NOT NULL,
  `nombre_programa` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `codigo_cnof` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nivel_formativo` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Profesional Técnico',
  `unidad_competencia_general` text COLLATE utf8mb4_unicode_ci COMMENT 'Inmutable para docentes (HU-06 / HU-08 RN-01)',
  `estado` tinyint(1) NOT NULL DEFAULT '1' COMMENT '1: Activo, 0: Inactivo (Soft Delete)',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `codigo_cnof` (`codigo_cnof`),
  KEY `idx_programas_institucion` (`institucion_id`,`estado`),
  CONSTRAINT `fk_programas_institucion` FOREIGN KEY (`institucion_id`) REFERENCES `Instituciones` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcado de datos para la tabla `Programas_Estudio` (3 registros)
INSERT INTO `Programas_Estudio` (`id`, `institucion_id`, `nombre_programa`, `codigo_cnof`, `nivel_formativo`, `unidad_competencia_general`, `estado`, `created_at`, `updated_at`) VALUES ('1', '1', 'Gastronomía', 'CNOF-I2601-3-001', 'Profesional Técnico', 'Gestionar y ejecutar procesos culinarios de gastronomía peruana e internacional aplicando buenas prácticas de manipulación e higiene alimentaria.', '1', '2026-11-14 22:07:00', '2026-11-14 22:07:00');
INSERT INTO `Programas_Estudio` (`id`, `institucion_id`, `nombre_programa`, `codigo_cnof`, `nivel_formativo`, `unidad_competencia_general`, `estado`, `created_at`, `updated_at`) VALUES ('2', '1', 'Diseño Gráfico', 'CNOF-M2142-3-002', 'Profesional Técnico', 'Desarrollar proyectos de comunicación visual y piezas gráficas publicitarias en medios digitales e impresos según requerimientos del cliente.', '1', '2026-11-14 22:07:00', '2026-11-14 22:07:00');
INSERT INTO `Programas_Estudio` (`id`, `institucion_id`, `nombre_programa`, `codigo_cnof`, `nivel_formativo`, `unidad_competencia_general`, `estado`, `created_at`, `updated_at`) VALUES ('3', '1', 'Construcción Civil', 'CNOF-F4100-3-003', 'Profesional Técnico', 'Asistir en la planificación, ejecución y supervisión de obras civiles cumpliendo el Reglamento Nacional de Edificaciones.', '1', '2026-11-14 22:07:00', '2026-11-14 22:07:00');

-- ---------------------------------------------------------------------
-- Estructura de tabla para `Roles`
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `Roles`;
CREATE TABLE `Roles` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre_rol` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Administrador, Director, Docente',
  `descripcion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `nombre_rol` (`nombre_rol`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcado de datos para la tabla `Roles` (3 registros)
INSERT INTO `Roles` (`id`, `nombre_rol`, `descripcion`, `estado`) VALUES ('1', 'Administrador', 'Administra todo el sistema SaaS, instituciones, suscripciones B2B, logs y backups', '1');
INSERT INTO `Roles` (`id`, `nombre_rol`, `descripcion`, `estado`) VALUES ('2', 'Director', 'Administra usuarios de su institución, carga programas CNOF y asigna unidades didácticas', '1');
INSERT INTO `Roles` (`id`, `nombre_rol`, `descripcion`, `estado`) VALUES ('3', 'Docente', 'Genera, edita y exporta sílabos, sesiones de aprendizaje e instrumentos de evaluación con IA', '1');

-- ---------------------------------------------------------------------
-- Estructura de tabla para `Unidades_Didacticas`
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `Unidades_Didacticas`;
CREATE TABLE `Unidades_Didacticas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `programa_id` int NOT NULL,
  `nombre` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `modulo_formativo` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `periodo_academico` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'I' COMMENT 'Ciclo I al VI',
  `creditos` int NOT NULL,
  `horas` int NOT NULL COMMENT 'Total de horas semestrales (16 semanas lectivas + 2 EFSRT)',
  `horas_teoricas` int NOT NULL DEFAULT '0' COMMENT 'Para validación matemática de créditos (HU-08 RN-04)',
  `horas_practicas` int NOT NULL DEFAULT '0' COMMENT 'Para validación matemática de créditos (HU-08 RN-04)',
  `unidad_competencia` text COLLATE utf8mb4_unicode_ci COMMENT 'Unidad de competencia asociada (Solo lectura para docente)',
  `capacidad_ud` text COLLATE utf8mb4_unicode_ci COMMENT 'Capacidad técnica de la Unidad Didáctica',
  `sumilla_base` text COLLATE utf8mb4_unicode_ci,
  `competencias_transversales` json DEFAULT NULL COMMENT 'Lista oficial de competencias para la empleabilidad',
  `bibliografia_oficial` json DEFAULT NULL COMMENT 'Referencias bibliográficas cargadas por el Director (HU-06)',
  `estado` tinyint(1) NOT NULL DEFAULT '1' COMMENT '1: Activo, 0: Inactivo (Soft Delete)',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_unidades_programa` (`programa_id`,`estado`),
  CONSTRAINT `fk_unidades_programa` FOREIGN KEY (`programa_id`) REFERENCES `Programas_Estudio` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcado de datos para la tabla `Unidades_Didacticas` (3 registros)
INSERT INTO `Unidades_Didacticas` (`id`, `programa_id`, `nombre`, `modulo_formativo`, `periodo_academico`, `creditos`, `horas`, `horas_teoricas`, `horas_practicas`, `unidad_competencia`, `capacidad_ud`, `sumilla_base`, `competencias_transversales`, `bibliografia_oficial`, `estado`, `created_at`, `updated_at`) VALUES ('1', '1', 'Cocina Peruana', 'Módulo I: Técnicas Culinarias Base', 'II', '4', '90', '36', '54', 'UC1: Elaborar potajes representativos de la gastronomía regional peruana aplicando técnicas culinarias y normas BPM.', 'Prepara platos de la gastronomía peruana con creatividad y calidad, aplicando técnicas culinarias y normas de higiene.', 'La unidad didáctica desarrolla competencias en la preparación de platos de la gastronomía peruana, aplicando técnicas culinarias y normas de higiene.', '[\"Trabajo en equipo\", \"Comunicación efectiva\", \"Ética profesional\", \"Pensamiento crítico\"]', '[\"MINEDU (2022). Catálogo Nacional de la Oferta Formativa - Gastronomía.\", \"Acurio, G. (2015). Perú: La Gastronomía.\"]', '1', '2026-11-14 22:07:00', '2026-11-14 22:07:00');
INSERT INTO `Unidades_Didacticas` (`id`, `programa_id`, `nombre`, `modulo_formativo`, `periodo_academico`, `creditos`, `horas`, `horas_teoricas`, `horas_practicas`, `unidad_competencia`, `capacidad_ud`, `sumilla_base`, `competencias_transversales`, `bibliografia_oficial`, `estado`, `created_at`, `updated_at`) VALUES ('2', '2', 'Diseño Gráfico Publicitario', 'Módulo II: Producción Gráfica y Digital', 'III', '4', '90', '36', '54', 'UC2: Elaborar piezas gráficas publicitarias aplicando fundamentos de composición, teoría del color y tipografía.', 'Aplica técnicas de diseño gráfico en la elaboración de piezas publicitarias impresas y digitales.', 'La unidad didáctica aborda los fundamentos de composición visual, psicología del color y diagramación publicitaria.', '[\"Trabajo en equipo\", \"Comunicación efectiva\", \"Innovación\", \"Pensamiento crítico\"]', '[\"Wong, W. (2014). Fundamentos del diseño.\", \"Heller, E. (2012). Psicología del color.\"]', '1', '2026-11-14 22:07:00', '2026-11-14 22:07:00');
INSERT INTO `Unidades_Didacticas` (`id`, `programa_id`, `nombre`, `modulo_formativo`, `periodo_academico`, `creditos`, `horas`, `horas_teoricas`, `horas_practicas`, `unidad_competencia`, `capacidad_ud`, `sumilla_base`, `competencias_transversales`, `bibliografia_oficial`, `estado`, `created_at`, `updated_at`) VALUES ('3', '2', 'Dibujo Técnico', 'Módulo I: Fundamentos Visuales', 'I', '3', '72', '24', '48', 'UC1: Representar gráficamente objetos y espacios bidimensionales y tridimensionales.', 'Aplica normas de representación técnica y geometría descriptiva en proyectos de diseño.', 'Desarrolla habilidades de representación geométrica, escalas y proyecciones aplicadas al diseño.', '[\"Comunicación efectiva\", \"Resolución de problemas\"]', '[\"Ching, F. (2016). Manual de dibujo arquitectónico y gráfico.\"]', '1', '2026-11-14 22:07:00', '2026-11-14 22:07:00');

-- ---------------------------------------------------------------------
-- Estructura de tabla para `Usuarios`
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `Usuarios`;
CREATE TABLE `Usuarios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `institucion_id` int NOT NULL,
  `rol_id` int NOT NULL,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Cifrado obligatorio con Bcrypt ($2y$10$...)',
  `ultimo_acceso` datetime DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1' COMMENT '1: Activo, 0: Inactivo (Soft Delete HU-05)',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `fk_usuarios_rol` (`rol_id`),
  KEY `idx_usuarios_institucion_rol` (`institucion_id`,`rol_id`,`estado`),
  CONSTRAINT `fk_usuarios_institucion` FOREIGN KEY (`institucion_id`) REFERENCES `Instituciones` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_usuarios_rol` FOREIGN KEY (`rol_id`) REFERENCES `Roles` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcado de datos para la tabla `Usuarios` (5 registros)
INSERT INTO `Usuarios` (`id`, `institucion_id`, `rol_id`, `nombre`, `email`, `password_hash`, `ultimo_acceso`, `estado`, `created_at`, `updated_at`) VALUES ('1', '1', '1', 'José Eriberto Pinares Mejía', 'admin@iestp.edu.pe', '$2y$10$8S4S.l3lZLG5RvVl82WEDebBRWgg0mWmdRB0miRa8SgaX1uKt7HS6', '2026-11-14 22:10:07', '1', '2026-11-14 22:07:00', '2026-11-14 22:10:07');
INSERT INTO `Usuarios` (`id`, `institucion_id`, `rol_id`, `nombre`, `email`, `password_hash`, `ultimo_acceso`, `estado`, `created_at`, `updated_at`) VALUES ('2', '1', '2', 'Director Académico General', 'director@iestp.edu.pe', '$2y$10$8S4S.l3lZLG5RvVl82WEDebBRWgg0mWmdRB0miRa8SgaX1uKt7HS6', NULL, '1', '2026-11-14 22:07:00', '2026-11-14 22:07:00');
INSERT INTO `Usuarios` (`id`, `institucion_id`, `rol_id`, `nombre`, `email`, `password_hash`, `ultimo_acceso`, `estado`, `created_at`, `updated_at`) VALUES ('3', '1', '3', 'Ana Pérez García', 'ana.perez@iestp.edu.pe', '$2y$10$8S4S.l3lZLG5RvVl82WEDebBRWgg0mWmdRB0miRa8SgaX1uKt7HS6', '2026-11-14 22:10:07', '1', '2026-11-14 22:07:00', '2026-11-14 22:10:07');
INSERT INTO `Usuarios` (`id`, `institucion_id`, `rol_id`, `nombre`, `email`, `password_hash`, `ultimo_acceso`, `estado`, `created_at`, `updated_at`) VALUES ('4', '1', '3', 'Carlos Mendoza Ruiz', 'carlos.mendoza@iestp.edu.pe', '$2y$10$8S4S.l3lZLG5RvVl82WEDebBRWgg0mWmdRB0miRa8SgaX1uKt7HS6', NULL, '1', '2026-11-14 22:07:00', '2026-11-14 22:07:00');
INSERT INTO `Usuarios` (`id`, `institucion_id`, `rol_id`, `nombre`, `email`, `password_hash`, `ultimo_acceso`, `estado`, `created_at`, `updated_at`) VALUES ('5', '1', '3', 'María López Torres (Inactivo)', 'maria.lopez@iestp.edu.pe', '$2y$10$8S4S.l3lZLG5RvVl82WEDebBRWgg0mWmdRB0miRa8SgaX1uKt7HS6', NULL, '0', '2026-11-14 22:07:00', '2026-11-14 22:07:00');

SET FOREIGN_KEY_CHECKS = 1;
