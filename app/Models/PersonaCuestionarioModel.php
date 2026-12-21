<?php

namespace App\Models;

use CodeIgniter\Model;

class PersonaCuestionarioModel extends Model
{
    protected $table         = 'persona_cuestionario';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'resultado_encuesta_id',
        'pregunta_id',
        'pregunta_texto',
        'tipo_respuesta',
        'respuesta',
    ];

    public function listarPorResultado(int $resultadoId): array
    {
        return $this->where('resultado_encuesta_id', $resultadoId)
            ->orderBy('id', 'ASC')
            ->findAll();
    }
}
