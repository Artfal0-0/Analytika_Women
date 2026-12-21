USE capacitacion_qa;

-- 1. Usuarios de prueba (cédulas ecuatorianas válidas y contraseña para todos: 123456)
-- Hash generado con password_hash('123456', PASSWORD_DEFAULT)
INSERT INTO usuarios (nombre, cedula, numero, gmail, direccion, fecha_nacimiento, password_hash, rol) VALUES
('Carlos Mendoza',  '1710034065', '0991112233', 'carlos.creador@gmail.com',  'Av. Simón Bolívar y Sucre, Latacunga', '1990-05-14', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'creador'),
('Lucía Paredes',   '1713210019', '0984445566', 'lucia.instructor@gmail.com','Barrio Centro, Pujilí',                '1988-09-22', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'creador'),
('Mateo Villalba',  '0503170727', '0977778899', 'mateo.usuario@gmail.com',   'Cdla. El Bosque, Latacunga',          '2002-11-03', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'usuario'),
('Valeria Salazar', '1803299801', '0963332211', 'valeria.usuario@gmail.com', 'Av. Velasco Ibarra, Latacunga',       '2001-03-19', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'usuario')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

-- Obtener IDs de referencia para cursos
SET @creador_id    = (SELECT id FROM usuarios WHERE gmail = 'carlos.creador@gmail.com' LIMIT 1);
SET @instructor_1  = (SELECT id FROM usuarios WHERE gmail = 'lucia.instructor@gmail.com' LIMIT 1);
SET @instructor_2  = (SELECT id FROM usuarios WHERE gmail = 'carlos.creador@gmail.com' LIMIT 1);

-- 2. Tres cursos de capacitación (todos usando Imagen01.jpg y enlace a YouTube)
INSERT INTO cursos (nombre, modalidad, tema, horas, instructor_id, fecha_inicio, fecha_fin, logo_path, url_informacion, creador_id) VALUES
('Pruebas de Software y QA', 'Virtual', 'Pruebas unitarias, funcionales y regresión', 40, @instructor_1, '2026-10-01', '2026-10-30', '/capacitacion_qa/assets/uploads/cursos/Imagen01.jpg', 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', @creador_id),
('Desarrollo Web con PHP y MySQL', 'Híbrida', 'Consultas preparadas PDO, sesiones y formularios', 60, @instructor_2, '2026-11-02', '2026-12-05', '/capacitacion_qa/assets/uploads/cursos/Imagen01.jpg', 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', @creador_id),
('Control de Versiones con Git', 'Presencial', 'Ramas, pull requests y resolución de conflictos', 24, @instructor_1, '2026-11-10', '2026-11-28', '/capacitacion_qa/assets/uploads/cursos/Imagen01.jpg', 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', @creador_id);

SET @curso_1 = (SELECT id FROM cursos WHERE nombre = 'Pruebas de Software y QA' LIMIT 1);
SET @curso_2 = (SELECT id FROM cursos WHERE nombre = 'Desarrollo Web con PHP y MySQL' LIMIT 1);
SET @curso_3 = (SELECT id FROM cursos WHERE nombre = 'Control de Versiones con Git' LIMIT 1);

-- 3. Preguntas de Verdadero (1) o Falso (0) ligadas a cada curso
INSERT INTO preguntas (curso_id, enunciado, respuesta_correcta) VALUES
-- Curso 1: Pruebas de Software y QA
(@curso_1, 'Una prueba de caja negra evalúa la funcionalidad sin requerir acceso al código fuente interno.', 1),
(@curso_1, 'La prueba de regresión se ejecuta únicamente antes de escribir el código inicial.', 0),
(@curso_1, 'Los valores límite ayudan a detectar errores en las fronteras de un rango válido.', 1),

-- Curso 2: Desarrollo Web con PHP y MySQL
(@curso_2, 'Las sentencias preparadas con PDO ayudan a prevenir ataques de inyección SQL.', 1),
(@curso_2, 'Validar datos solo en JavaScript es suficiente para garantizar la seguridad del servidor.', 0),
(@curso_2, 'La función htmlspecialchars ayuda a mitigar vulnerabilidades de tipo XSS reflejado.', 1),

-- Curso 3: Control de Versiones con Git
(@curso_3, 'El comando git branch permite crear, listar o eliminar ramas en un repositorio.', 1),
(@curso_3, 'Hacer un git commit envía automáticamente los cambios al repositorio remoto en GitHub.', 0),
(@curso_3, 'Un conflicto de merge ocurre cuando dos ramas modifican las mismas líneas de forma incompatible.', 1);