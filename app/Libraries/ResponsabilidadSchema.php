<?php

namespace App\Libraries;

use CodeIgniter\Database\BaseConnection;
use Config\Database;

/**
 * Garantiza las 5 tablas simplificadas del módulo Responsabilidad Social
 * (sin modificar las tablas existentes usuarios y roles).
 */
class ResponsabilidadSchema
{
    private static bool $checked = false;

    public static function ensureTables(?BaseConnection $db = null): void
    {
        if (self::$checked && $db === null) {
            return;
        }

        $db ??= Database::connect();

        $required = [
            'cuestionario_preguntas',
            'personas',
            'resultado_encuesta',
            'persona_cuestionario',
            'evidencias_encuesta',
        ];

        $missing = false;
        foreach ($required as $table) {
            if (! $db->tableExists($table)) {
                $missing = true;
                break;
            }
        }

        if ($missing) {
            self::createTables($db);
        }

        self::upgradeLegacyColumnsIfNeeded($db);
        self::seedDefaultQuestions($db);
        self::$checked = true;
    }

    private static function createTables(BaseConnection $db): void
    {
        $queries = [
            "CREATE TABLE IF NOT EXISTS `cuestionario_preguntas` (
                `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                `pregunta` TEXT NOT NULL,
                `tipo_respuesta` ENUM('si_no', 'texto_corto') NOT NULL DEFAULT 'si_no',
                `orden` INT UNSIGNED NOT NULL DEFAULT 1,
                `activo` TINYINT(1) NOT NULL DEFAULT 1,
                `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                KEY `idx_cp_activo_orden` (`activo`, `orden`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS `personas` (
                `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                `cedula` VARCHAR(20) DEFAULT NULL,
                `nombre` VARCHAR(150) DEFAULT NULL,
                `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uq_personas_cedula` (`cedula`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS `resultado_encuesta` (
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
                    ON UPDATE CASCADE ON DELETE SET NULL,
                CONSTRAINT `fk_re_usuario`
                    FOREIGN KEY (`usuario_registro_id`) REFERENCES `usuarios` (`id`)
                    ON UPDATE CASCADE ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS `persona_cuestionario` (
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
                    ON UPDATE CASCADE ON DELETE CASCADE,
                CONSTRAINT `fk_pc_pregunta`
                    FOREIGN KEY (`pregunta_id`) REFERENCES `cuestionario_preguntas` (`id`)
                    ON UPDATE CASCADE ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS `evidencias_encuesta` (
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
                    ON UPDATE CASCADE ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        ];

        foreach ($queries as $sql) {
            $db->query($sql);
        }
    }

    /**
     * Adapta automáticamente tablas creadas con la versión previa de 6 tablas,
     * evitando errores si la BD ya había sido inicializada.
     */
    private static function upgradeLegacyColumnsIfNeeded(BaseConnection $db): void
    {
        if ($db->fieldExists('cuestionario_id', 'cuestionario_preguntas')) {
            self::dropForeignKeyIfExists($db, 'cuestionario_preguntas', 'fk_cp_cuestionario');
            $db->query("ALTER TABLE `cuestionario_preguntas` DROP COLUMN `cuestionario_id`");
        }

        if ($db->fieldExists('cuestionario_id', 'resultado_encuesta')) {
            self::dropForeignKeyIfExists($db, 'resultado_encuesta', 'fk_re_cuestionario');
            $db->query("ALTER TABLE `resultado_encuesta` DROP COLUMN `cuestionario_id`");
        }

        if (! $db->fieldExists('codigo_caso', 'resultado_encuesta')) {
            $db->query("ALTER TABLE `resultado_encuesta` ADD COLUMN `codigo_caso` VARCHAR(30) NULL AFTER `id`");
            $rows = $db->table('resultado_encuesta')->select('id, anio')->get()->getResultArray();
            foreach ($rows as $row) {
                $codigo = sprintf('RS-%d-%04d', (int) ($row['anio'] ?: date('Y')), (int) $row['id']);
                $db->table('resultado_encuesta')->where('id', $row['id'])->update(['codigo_caso' => $codigo]);
            }
            $db->query("ALTER TABLE `resultado_encuesta` MODIFY COLUMN `codigo_caso` VARCHAR(30) NOT NULL");
            $db->query("ALTER TABLE `resultado_encuesta` ADD UNIQUE KEY `uq_re_codigo_caso` (`codigo_caso`)");
        }

        if (! $db->fieldExists('es_anonimo', 'resultado_encuesta')) {
            $db->query("ALTER TABLE `resultado_encuesta` ADD COLUMN `es_anonimo` TINYINT(1) NOT NULL DEFAULT 0 AFTER `usuario_registro_id`");
            self::dropForeignKeyIfExists($db, 'resultado_encuesta', 'fk_re_persona');
            $db->query("ALTER TABLE `resultado_encuesta` MODIFY COLUMN `persona_id` INT UNSIGNED DEFAULT NULL");
            $db->query("ALTER TABLE `resultado_encuesta` ADD CONSTRAINT `fk_re_persona` FOREIGN KEY (`persona_id`) REFERENCES `personas` (`id`) ON UPDATE CASCADE ON DELETE SET NULL");
        }

        foreach (['cedula', 'nombre', 'total_preguntas', 'respuestas_json', 'updated_at'] as $col) {
            if ($db->fieldExists($col, 'resultado_encuesta')) {
                $db->query("ALTER TABLE `resultado_encuesta` DROP COLUMN `{$col}`");
            }
        }

        if ($db->fieldExists('persona_id', 'persona_cuestionario')) {
            self::dropForeignKeyIfExists($db, 'persona_cuestionario', 'fk_pc_persona');
            $db->query("ALTER TABLE `persona_cuestionario` DROP COLUMN `persona_id`");
        }
        if ($db->fieldExists('cuestionario_id', 'persona_cuestionario')) {
            self::dropForeignKeyIfExists($db, 'persona_cuestionario', 'fk_pc_cuestionario');
            $db->query("ALTER TABLE `persona_cuestionario` DROP COLUMN `cuestionario_id`");
        }

        if ($db->fieldExists('nombre_guardado', 'evidencias_encuesta')) {
            $db->query("ALTER TABLE `evidencias_encuesta` DROP COLUMN `nombre_guardado`");
        }

        if ($db->fieldExists('edad', 'personas')) {
            $db->query("ALTER TABLE `personas` MODIFY COLUMN `cedula` VARCHAR(20) DEFAULT NULL, MODIFY COLUMN `nombre` VARCHAR(150) DEFAULT NULL");
            foreach (['edad', 'sexo', 'genero', 'ciudad', 'provincia', 'region'] as $col) {
                if ($db->fieldExists($col, 'personas')) {
                    $db->query("ALTER TABLE `personas` DROP COLUMN `{$col}`");
                }
            }
        }

        if ($db->tableExists('cuestionarios')) {
            $db->query("DROP TABLE IF EXISTS `cuestionarios`");
        }
    }

    private static function dropForeignKeyIfExists(BaseConnection $db, string $table, string $constraint): void
    {
        $exists = $db->query(
            'SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND CONSTRAINT_NAME = ? AND CONSTRAINT_TYPE = "FOREIGN KEY"',
            [$table, $constraint]
        )->getRowArray();

        if ($exists) {
            $db->query("ALTER TABLE `{$table}` DROP FOREIGN KEY `{$constraint}`");
        }
    }

    private static function seedDefaultQuestions(BaseConnection $db): void
    {
        $count = $db->table('cuestionario_preguntas')->countAllResults();
        if ($count > 0) {
            return;
        }

        $preguntas = [
            ['¿Ha recibido algún tipo de maltrato físico, psicológico o verbal?', 'si_no', 1],
            ['¿Ha acudido a un médico o centro de salud a causa de agresiones o maltrato?', 'si_no', 2],
            ['¿Ha sufrido amenazas, intimidación o control sobre sus actividades o recursos?', 'si_no', 3],
            ['¿Considera que su integridad física o emocional se encuentra en peligro actualmente?', 'si_no', 4],
            ['¿Ha solicitado ayuda institucional o presentado alguna denuncia previa por violencia de género?', 'si_no', 5],
            ['Describa brevemente los hechos o cualquier detalle adicional relevante para el caso:', 'texto_corto', 6],
        ];

        foreach ($preguntas as [$texto, $tipo, $orden]) {
            $db->table('cuestionario_preguntas')->insert([
                'pregunta'       => $texto,
                'tipo_respuesta' => $tipo,
                'orden'          => $orden,
                'activo'         => 1,
            ]);
        }
    }
}
