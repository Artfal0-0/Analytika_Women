<?php

namespace App\Models;

use CodeIgniter\Model;

class EvidenciaEncuestaModel extends Model
{
    protected $table         = 'evidencias_encuesta';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'resultado_encuesta_id',
        'nombre_original',
        'ruta_completa',
        'tipo_mime',
        'tamano_bytes',
    ];

    public function listarPorResultado(int $resultadoId): array
    {
        return $this->where('resultado_encuesta_id', $resultadoId)
            ->orderBy('id', 'ASC')
            ->findAll();
    }
}
