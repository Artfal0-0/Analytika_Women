<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table            = 'usuarios';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'nombre',
        'correo',
        'password',
        'rol_id',
        'activo',
    ];

    /**
     * Busca un usuario por correo e incluye el nombre de su rol.
     */
    public function buscarPorCorreo(string $correo): ?array
    {
        return $this->select('usuarios.id, usuarios.nombre, usuarios.correo, usuarios.password, usuarios.rol_id, usuarios.activo, roles.nombre AS rol_nombre, roles.descripcion AS rol_descripcion')
            ->join('roles', 'roles.id = usuarios.rol_id')
            ->where('usuarios.correo', $correo)
            ->first();
    }
}
