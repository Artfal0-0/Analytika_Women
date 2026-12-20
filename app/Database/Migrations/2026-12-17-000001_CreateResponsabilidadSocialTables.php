<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateResponsabilidadSocialTables extends Migration
{
    public function up()
    {
        \App\Libraries\ResponsabilidadSchema::ensureTables($this->db);
    }

    public function down()
    {
        $this->forge->dropTable('evidencias_encuesta', true);
        $this->forge->dropTable('persona_cuestionario', true);
        $this->forge->dropTable('resultado_encuesta', true);
        $this->forge->dropTable('personas', true);
        $this->forge->dropTable('cuestionario_preguntas', true);
    }
}
