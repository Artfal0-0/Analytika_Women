CREATE DATABASE IF NOT EXISTS capacitacion_qa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE capacitacion_qa;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    cedula VARCHAR(13) NOT NULL UNIQUE,
    numero VARCHAR(20) NOT NULL,
    gmail VARCHAR(150) NOT NULL UNIQUE,
    direccion VARCHAR(200) NOT NULL,
    fecha_nacimiento DATE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    rol ENUM('usuario', 'creador') NOT NULL DEFAULT 'usuario',
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE cursos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    modalidad ENUM('Presencial', 'Virtual', 'Híbrida') NOT NULL,
    tema VARCHAR(150) NOT NULL,
    horas INT NOT NULL,
    instructor_id INT NOT NULL,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE NOT NULL,
    logo_path VARCHAR(255) NOT NULL,
    url_informacion VARCHAR(255) NOT NULL,
    creador_id INT NOT NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_curso_instructor FOREIGN KEY (instructor_id) REFERENCES usuarios(id) ON DELETE RESTRICT,
    CONSTRAINT fk_curso_creador FOREIGN KEY (creador_id) REFERENCES usuarios(id) ON DELETE RESTRICT
);

CREATE TABLE preguntas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    curso_id INT NOT NULL,
    enunciado TEXT NOT NULL,
    respuesta_correcta TINYINT(1) NOT NULL COMMENT '1 = Verdadero, 0 = Falso',
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_pregunta_curso FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE
);

CREATE TABLE evaluaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    curso_id INT NOT NULL,
    total_preguntas INT NOT NULL,
    aciertos INT NOT NULL,
    calificacion DECIMAL(5,2) NOT NULL COMMENT 'Escala 0 a 100',
    aprobado TINYINT(1) NOT NULL COMMENT '1 si calificacion >= 70',
    fecha_evaluacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_eval_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    CONSTRAINT fk_eval_curso FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE
);