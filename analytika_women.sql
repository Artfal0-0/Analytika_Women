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
