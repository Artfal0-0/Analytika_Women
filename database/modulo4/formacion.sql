
-- =====================================================
-- ANALYTIKA WOMEN
-- MODULO 4: FORMACION CONTINUA Y EVENTOS
-- =====================================================

-- Tabla de cursos y eventos
USE analytika_women;

CREATE TABLE IF NOT EXISTS m4_formaciones (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    descripcion TEXT NOT NULL,

    tipo ENUM('curso', 'evento') NOT NULL,

    modalidad ENUM(
        'virtual',
        'presencial',
        'hibrida'
    ) NOT NULL,

    fecha_inicio DATE NOT NULL,
    fecha_fin DATE NOT NULL,
    hora_inicio TIME NULL,
    hora_fin TIME NULL,

    lugar VARCHAR(200) NULL,
    enlace_virtual VARCHAR(500) NULL,
    imagen VARCHAR(255) NULL,
    cupo INT UNSIGNED NULL,

    estado ENUM(
        'borrador',
        'publicado',
        'finalizado',
        'cancelado'
    ) NOT NULL DEFAULT 'borrador',

    creado_por INT UNSIGNED NOT NULL,

    created_at DATETIME NULL,
    updated_at DATETIME NULL,

    CONSTRAINT fk_m4_formaciones_usuario
        FOREIGN KEY (creado_por)
        REFERENCES usuarios(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    INDEX idx_m4_tipo (tipo),
    INDEX idx_m4_estado (estado),
    INDEX idx_m4_fecha (fecha_inicio)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- Tabla de inscripciones
CREATE TABLE IF NOT EXISTS m4_inscripciones (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    formacion_id INT UNSIGNED NOT NULL,
    usuario_id INT UNSIGNED NOT NULL,

    fecha_inscripcion DATETIME NOT NULL
        DEFAULT CURRENT_TIMESTAMP,

    estado ENUM(
        'inscrito',
        'confirmado',
        'completado',
        'cancelado'
    ) NOT NULL DEFAULT 'inscrito',

    created_at DATETIME NULL,
    updated_at DATETIME NULL,

    CONSTRAINT fk_m4_inscripciones_formacion
        FOREIGN KEY (formacion_id)
        REFERENCES m4_formaciones(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    CONSTRAINT fk_m4_inscripciones_usuario
        FOREIGN KEY (usuario_id)
        REFERENCES usuarios(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    CONSTRAINT uk_m4_inscripcion_usuario
        UNIQUE (formacion_id, usuario_id)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- Tabla de certificados
CREATE TABLE IF NOT EXISTS m4_certificados (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    inscripcion_id INT UNSIGNED NOT NULL,

    codigo VARCHAR(100) NOT NULL UNIQUE,
    token_validacion CHAR(64) NOT NULL UNIQUE,

    fecha_emision DATETIME NOT NULL
        DEFAULT CURRENT_TIMESTAMP,

    archivo VARCHAR(255) NULL,

    estado ENUM(
        'vigente',
        'anulado'
    ) NOT NULL DEFAULT 'vigente',

    created_at DATETIME NULL,
    updated_at DATETIME NULL,

    CONSTRAINT fk_m4_certificados_inscripcion
        FOREIGN KEY (inscripcion_id)
        REFERENCES m4_inscripciones(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    CONSTRAINT uk_m4_certificado_inscripcion
        UNIQUE (inscripcion_id)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- FIN DEL MODULO 4
