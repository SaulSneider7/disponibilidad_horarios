-- =====================================================
-- BASE DE DATOS
-- Sistema de Disponibilidad de Profesores
-- MySQL 8+
-- =====================================================

CREATE DATABASE IF NOT EXISTS disponibilidad_docentes
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE disponibilidad_docentes;

-- =====================================================
-- TABLA: ADMINISTRADORES
-- =====================================================

CREATE TABLE administradores (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    estado BOOLEAN NOT NULL DEFAULT TRUE
);

-- =====================================================
-- TABLA: PROFESORES
-- =====================================================

CREATE TABLE profesores (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codigo_docente VARCHAR(20) NOT NULL UNIQUE,
    apellidos VARCHAR(100) NOT NULL,
    nombres VARCHAR(100) NOT NULL,
    celular VARCHAR(20),
    correo_institucional VARCHAR(150) NOT NULL UNIQUE,
    correo_personal VARCHAR(150),
    observacion_general TEXT,
    fecha_actualizacion_disponibilidad DATETIME NULL,
    estado BOOLEAN NOT NULL DEFAULT TRUE
);

-- =====================================================
-- TABLA: CARRERAS
-- =====================================================

CREATE TABLE carreras (
    id SMALLINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre_carrera VARCHAR(150) NOT NULL UNIQUE,
    estado BOOLEAN NOT NULL DEFAULT TRUE
);

-- =====================================================
-- TABLA: CURSOS
-- =====================================================

CREATE TABLE cursos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_carrera SMALLINT UNSIGNED NOT NULL,
    nombre_curso VARCHAR(200) NOT NULL,
    estado BOOLEAN NOT NULL DEFAULT TRUE,

    CONSTRAINT fk_curso_carrera
        FOREIGN KEY (id_carrera)
        REFERENCES carreras(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    CONSTRAINT uk_curso_carrera
        UNIQUE (id_carrera, nombre_curso)
);

-- =====================================================
-- TABLA: PROFESOR_CARRERA
-- =====================================================

CREATE TABLE profesor_carrera (
    id_profesor INT UNSIGNED NOT NULL,
    id_carrera SMALLINT UNSIGNED NOT NULL,

    PRIMARY KEY (id_profesor, id_carrera),

    CONSTRAINT fk_pc_profesor
        FOREIGN KEY (id_profesor)
        REFERENCES profesores(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_pc_carrera
        FOREIGN KEY (id_carrera)
        REFERENCES carreras(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

-- =====================================================
-- TABLA: PROFESOR_CURSO
-- =====================================================

CREATE TABLE profesor_curso (
    id_profesor INT UNSIGNED NOT NULL,
    id_curso INT UNSIGNED NOT NULL,

    PRIMARY KEY (id_profesor, id_curso),

    CONSTRAINT fk_pcu_profesor
        FOREIGN KEY (id_profesor)
        REFERENCES profesores(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_pcu_curso
        FOREIGN KEY (id_curso)
        REFERENCES cursos(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

-- =====================================================
-- TABLA: DISPONIBILIDAD
-- =====================================================

CREATE TABLE disponibilidad (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_profesor INT UNSIGNED NOT NULL,

    dia_semana ENUM(
        'Lunes',
        'Martes',
        'Miércoles',
        'Jueves',
        'Viernes',
        'Sábado'
    ) NOT NULL,

    hora_inicio TIME NOT NULL,
    hora_fin TIME NOT NULL,

    CONSTRAINT fk_disponibilidad_profesor
        FOREIGN KEY (id_profesor)
        REFERENCES profesores(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT chk_horas
        CHECK (hora_inicio < hora_fin)
);

-- =====================================================
-- ÍNDICES PARA RENDIMIENTO
-- =====================================================
CREATE INDEX idx_profesores_busqueda
ON profesores(apellidos, nombres);

CREATE INDEX idx_profesores_codigo
ON profesores(codigo_docente);

CREATE INDEX idx_profesores_estado
ON profesores(estado);

CREATE INDEX idx_cursos_carrera
ON cursos(id_carrera);

CREATE INDEX idx_disponibilidad_profesor_dia
ON disponibilidad(id_profesor, dia_semana);

CREATE INDEX idx_disponibilidad_profesor
ON disponibilidad(id_profesor);


CREATE INDEX idx_profesor_carrera_completo
ON profesor_carrera(id_profesor, id_carrera);


CREATE INDEX idx_profesor_curso_completo
ON profesor_curso(id_profesor, id_curso);


-- =====================================================
-- VISTAS
-- =====================================================


DROP VIEW IF EXISTS v_profesor_carreras;

CREATE VIEW v_profesor_carreras AS
SELECT
    pc.id_profesor,

    GROUP_CONCAT(
        DISTINCT c.nombre_carrera
        ORDER BY c.nombre_carrera
        SEPARATOR ', '
    ) AS carreras

FROM profesor_carrera pc

INNER JOIN carreras c
ON c.id = pc.id_carrera

GROUP BY pc.id_profesor;


DROP VIEW IF EXISTS v_profesor_cursos;

CREATE VIEW v_profesor_cursos AS
SELECT
    pc.id_profesor,

    GROUP_CONCAT(
        DISTINCT cu.nombre_curso
        ORDER BY cu.nombre_curso
        SEPARATOR ', '
    ) AS cursos

FROM profesor_curso pc

INNER JOIN cursos cu
ON cu.id = pc.id_curso

GROUP BY pc.id_profesor;


DROP VIEW IF EXISTS v_profesor_detalle;

CREATE VIEW v_profesor_detalle AS
SELECT

    p.id,

    p.codigo_docente,

    p.nombres,

    p.apellidos,

    p.celular,

    p.correo_institucional,

    p.correo_personal,

    COALESCE(vc.carreras,'') AS carreras,

    COALESCE(vcu.cursos,'') AS cursos,

    p.fecha_actualizacion_disponibilidad,

    p.estado

FROM profesores p

LEFT JOIN v_profesor_carreras vc
ON vc.id_profesor = p.id

LEFT JOIN v_profesor_cursos vcu
ON vcu.id_profesor = p.id;



-- =====================================================
-- DATOS INICIALES
-- =====================================================

INSERT INTO carreras (nombre_carrera)
VALUES ('ESTUDIOS GENERALES'), ('ADMINISTRACION INDUSTRIAL'), ('DISEÑO GRAFICO'), ('ADMINISTRACION LOGISTICA'), ('ADMINISTRACION DE NEGOCIOS INTERNACIONALES'), ('CONTABILIDAD'), ('INGENIERIA DE SOFTWARE E INTELIGENCIA ARTIFICIAL'), ('ADMINISTRACION DE EMPRESAS'), ('ADMINISTRACION DE RECURSOS HUMANOS'), ('INFORMATICA Y DESARROLLO DE APLICACIONES WEB');

INSERT INTO profesores (codigo_docente, apellidos, nombres, celular, correo_institucional, correo_personal)
VALUES ('1074329', 'CHAVEZ CHICO', 'SAUL SNEIDER', "925640292", 'sschavez@senati.pe', 'saulsneider@hotmail.com');

INSERT INTO cursos (id_carrera, nombre_curso)
VALUES (1, 'MATEMÁTICA'), (1, 'FISICA Y QUÍMICA'), (1, 'INGLES'), (1, 'INFORMATICA BASICA'), (1, 'TECNICAS Y METODOS DE APRENDIZAJE INVESTIGATIVO'), (1, 'LENGUAJE Y COMUNICACION'), (1, 'DESARROLLO PERSONAL Y TALLER DE LIDERAZGO'), (1, 'COMPETENCIAS DIGITALES PARA LA INDUSTRIA'), (1, 'INTRODUCCION A LAS TECNOLOGIAS DE LA INFORMACION');

INSERT INTO cursos (id_carrera, nombre_curso)
VALUES (3, 'EDICIÓN VECTORIAL'),
(3, 'PERCEPCIÓN Y COLOR'),
(3, 'FOTOGRAFÍA DIGITAL'),
(3, 'EDICIÓN DE MAPA DE BITS'),
(3, 'ILUSTRACIÓN Y COMPOSICIÓN'),
(3, 'MORFOLOGÍA'),
(3, 'TIPOGRAFÍA'),
(3, 'DIAGRAMACIÓN'),
(3, 'EDICIÓN DE VIDEO'),
(3, 'MODELADO Y ANIMACIÓN 3D'),
(3, 'MARKETING DIGITAL'),
(3, 'CALIDAD TOTAL'),
(3, 'DESIGN THINKING E INNOVACIÓN EN COMUNICACIONES'),
(3, 'BRANDING, IDENTIDAD VISUAL, E IMAGEN CORPORATIVA'),
(3, 'EXPERIENCIA DE USUARIO UX');