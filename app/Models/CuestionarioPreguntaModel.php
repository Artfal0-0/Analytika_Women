<?php

namespace App\Models;

use CodeIgniter\Model;

class CuestionarioPreguntaModel extends Model
{
    protected $table         = 'cuestionario_preguntas';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'pregunta',
        'tipo_respuesta',
        'orden',
        'activo',
    ];

    public function listarPreguntas(bool $soloActivas = false): array
    {
        $builder = $this->orderBy('orden', 'ASC')
            ->orderBy('id', 'ASC');

        if ($soloActivas) {
            $builder->where('activo', 1);
        }

        return $builder->findAll();
    }

    public function siguienteOrden(): int
    {
        $row = $this->selectMax('orden')->first();

        return ((int) ($row['orden'] ?? 0)) + 1;
    }
}
