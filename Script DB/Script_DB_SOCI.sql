-- =====================================================================
-- SCRIPT DDL: SISTEMA DE ORQUESTACIÓN CURRICULAR INTELIGENTE (SOCI)
-- NORMALIZADO EN 3FN PARA SOPORTE RAG Y MYSQL 8.0
-- =====================================================================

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

-- =====================================================================
-- OPERACIONES CRUD PRINCIPALES (Ejemplo para Documentos Académicos)
-- =====================================================================

-- CREATE (Inyección del resultado del motor RAG)
INSERT INTO Documentos_Academicos (docente_unidad_id, tipo, contenido_json, estado) 
VALUES (1, 'Silabo', '{"sumilla": "El curso desarrolla...", "semanas": 18}', 'Borrador');

-- READ (Obtener los sílabos aprobados de un docente)
SELECT da.id, da.tipo, da.fecha_generacion, du.semestre, ud.nombre AS curso
FROM Documentos_Academicos da
INNER JOIN Docente_Unidad du ON da.docente_unidad_id = du.id
INNER JOIN Unidades_Didacticas ud ON du.unidad_id = ud.id
WHERE du.usuario_id = 12 AND da.estado = 'Aprobado';

-- UPDATE (El docente aprueba el borrador del Sílabo)
UPDATE Documentos_Academicos 
SET estado = 'Aprobado', contenido_json = '{"sumilla": "Texto editado...", "semanas": 18}' 
WHERE id = 5;

-- DELETE (Soft Delete o Eliminación de Borrador)
DELETE FROM Documentos_Academicos WHERE id = 5 AND estado = 'Borrador';