-- Base de datos: analytika_women
-- Sistema de Login con 3 roles (admin, investigacion, usuario)

CREATE DATABASE IF NOT EXISTS `analytika_women`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `analytika_women`;

-- Tabla de roles
CREATE TABLE IF NOT EXISTS `roles` (
  `id` TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(50) NOT NULL,
  `descripcion` VARCHAR(150) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_roles_nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de usuarios para el login
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(100) NOT NULL,
  `correo` VARCHAR(120) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `rol_id` TINYINT UNSIGNED NOT NULL,
  `activo` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_usuarios_correo` (`correo`),
  KEY `idx_usuarios_rol_id` (`rol_id`),
  CONSTRAINT `fk_usuarios_rol`
    FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertar los 3 roles del sistema
INSERT INTO `roles` (`id`, `nombre`, `descripcion`) VALUES
  (1, 'admin', 'Administrador con acceso total al sistema'),
  (2, 'investigacion', 'Grupo de investigacion con acceso a modulos institucionales y personal'),
  (3, 'usuario', 'Usuario normal con acceso a Quienes somos, Areas de trabajo y Formulario')
ON DUPLICATE KEY UPDATE
  `descripcion` = VALUES(`descripcion`);

-- Usuarios de prueba (contrasena para todos: 123456)
INSERT INTO `usuarios` (`nombre`, `correo`, `password`, `rol_id`, `activo`) VALUES
  ('Administrador General', 'admin@analytika.com', '$2y$12$n92EgcFZw0/OIDRg48c9EOSd7RPWPcl7ubuGpID3Kx2v3xU0CR8.q', 1, 1),
  ('Grupo de Investigacion', 'investigacion@analytika.com', '$2y$12$n92EgcFZw0/OIDRg48c9EOSd7RPWPcl7ubuGpID3Kx2v3xU0CR8.q', 2, 1),
  ('Usuario Normal', 'usuario@analytika.com', '$2y$12$n92EgcFZw0/OIDRg48c9EOSd7RPWPcl7ubuGpID3Kx2v3xU0CR8.q', 3, 1)
ON DUPLICATE KEY UPDATE
  `nombre` = VALUES(`nombre`),
  `password` = VALUES(`password`),
  `rol_id` = VALUES(`rol_id`),
  `activo` = VALUES(`activo`);

-- =========================================================
-- MODULO: RESPONSABILIDAD SOCIAL - DENUNCIA DE VIOLENCIA DE GENERO
-- (Cuestionario unico, soporte anonimo y storage confidencial por codigo de caso)
-- =========================================================

-- 1. Tabla de preguntas configurables del cuestionario Denuncia de Violencia de Genero
CREATE TABLE IF NOT EXISTS `cuestionario_preguntas` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `pregunta` TEXT NOT NULL,
  `tipo_respuesta` ENUM('si_no', 'texto_corto') NOT NULL DEFAULT 'si_no',
  `orden` INT UNSIGNED NOT NULL DEFAULT 1,
  `activo` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_cp_activo_orden` (`activo`, `orden`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabla de personas (opcional; solo cuando el registro no es anonimo)
CREATE TABLE IF NOT EXISTS `personas` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cedula` VARCHAR(20) DEFAULT NULL,
  `nombre` VARCHAR(150) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_personas_cedula` (`cedula`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabla principal de denuncias / resultados de encuesta (base para estadisticas)
CREATE TABLE IF NOT EXISTS `resultado_encuesta` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo_caso` VARCHAR(30) NOT NULL,
  `persona_id` INT UNSIGNED DEFAULT NULL,
  `usuario_registro_id` INT UNSIGNED DEFAULT NULL,
  `es_anonimo` TINYINT(1) NOT NULL DEFAULT 0,
  `edad` TINYINT UNSIGNED NOT NULL,
  `sexo` VARCHAR(60) DEFAULT NULL,
  `genero` VARCHAR(60) NOT NULL,
  `ciudad` VARCHAR(100) NOT NULL,
  `provincia` VARCHAR(100) NOT NULL,
  `region` VARCHAR(60) NOT NULL,
  `anio` SMALLINT UNSIGNED NOT NULL,
  `respuestas_si` INT UNSIGNED NOT NULL DEFAULT 0,
  `puntaje_calificacion` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
  `nivel_riesgo` ENUM('Bajo', 'Medio', 'Alto') NOT NULL DEFAULT 'Bajo',
  `ruta_evidencias` VARCHAR(500) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_re_codigo_caso` (`codigo_caso`),
  KEY `idx_re_persona` (`persona_id`),
  KEY `idx_re_anio` (`anio`),
  KEY `idx_re_provincia` (`provincia`),
  KEY `idx_re_region` (`region`),
  KEY `idx_re_riesgo` (`nivel_riesgo`),
  CONSTRAINT `fk_re_persona`
    FOREIGN KEY (`persona_id`) REFERENCES `personas` (`id`)
    ON UPDATE CASCADE
    ON DELETE SET NULL,
  CONSTRAINT `fk_re_usuario`
    FOREIGN KEY (`usuario_registro_id`) REFERENCES `usuarios` (`id`)
    ON UPDATE CASCADE
    ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Tabla detalle persona_cuestionario (preserva texto historico de cada pregunta respondida)
CREATE TABLE IF NOT EXISTS `persona_cuestionario` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `resultado_encuesta_id` INT UNSIGNED NOT NULL,
  `pregunta_id` INT UNSIGNED DEFAULT NULL,
  `pregunta_texto` TEXT NOT NULL,
  `tipo_respuesta` ENUM('si_no', 'texto_corto') NOT NULL DEFAULT 'si_no',
  `respuesta` TEXT NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_pc_resultado` (`resultado_encuesta_id`),
  KEY `idx_pc_pregunta` (`pregunta_id`),
  CONSTRAINT `fk_pc_resultado`
    FOREIGN KEY (`resultado_encuesta_id`) REFERENCES `resultado_encuesta` (`id`)
    ON UPDATE CASCADE
    ON DELETE CASCADE,
  CONSTRAINT `fk_pc_pregunta`
    FOREIGN KEY (`pregunta_id`) REFERENCES `cuestionario_preguntas` (`id`)
    ON UPDATE CASCADE
    ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Tabla de archivos de evidencia asociados al registro
CREATE TABLE IF NOT EXISTS `evidencias_encuesta` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `resultado_encuesta_id` INT UNSIGNED NOT NULL,
  `nombre_original` VARCHAR(255) NOT NULL,
  `ruta_completa` VARCHAR(500) NOT NULL,
  `tipo_mime` VARCHAR(120) DEFAULT NULL,
  `tamano_bytes` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_ee_resultado` (`resultado_encuesta_id`),
  CONSTRAINT `fk_ee_resultado`
    FOREIGN KEY (`resultado_encuesta_id`) REFERENCES `resultado_encuesta` (`id`)
    ON UPDATE CASCADE
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Preguntas base iniciales de Denuncia de Violencia de Genero
INSERT INTO `cuestionario_preguntas` (`id`, `pregunta`, `tipo_respuesta`, `orden`, `activo`) VALUES
  (1, '¿Ha recibido algún tipo de maltrato físico, psicológico o verbal?', 'si_no', 1, 1),
  (2, '¿Ha acudido a un médico o centro de salud a causa de agresiones o maltrato?', 'si_no', 2, 1),
  (3, '¿Ha sufrido amenazas, intimidación o control sobre sus actividades o recursos?', 'si_no', 3, 1),
  (4, '¿Considera que su integridad física o emocional se encuentra en peligro actualmente?', 'si_no', 4, 1),
  (5, '¿Ha solicitado ayuda institucional o presentado alguna denuncia previa por violencia de género?', 'si_no', 5, 1),
  (6, 'Describa brevemente los hechos o cualquier detalle adicional relevante para el caso:', 'texto_corto', 6, 1)
ON DUPLICATE KEY UPDATE
  `pregunta` = VALUES(`pregunta`),
  `tipo_respuesta` = VALUES(`tipo_respuesta`),
  `orden` = VALUES(`orden`),
  `activo` = VALUES(`activo`);
