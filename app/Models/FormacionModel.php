<?php

namespace App\Models;

use CodeIgniter\Model;

class FormacionModel extends Model
{
    protected $table = 'm4_formaciones';
    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $allowedFields = [
        'area_trabajo',
        'titulo',
        'institucion',
        'descripcion',
        'tipo',
        'modalidad',
        'fecha_inicio',
        'fecha_fin',
        'hora_inicio',
        'hora_fin',
        'lugar',
        'enlace_virtual',
        'imagen',
        'cupo',
        'estado',
        'creado_por',
        'updated_at'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}