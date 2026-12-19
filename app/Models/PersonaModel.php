<?php

namespace App\Models;

use CodeIgniter\Model;

class PersonaModel extends Model
{
    protected $table         = 'personas';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'cedula',
        'nombre',
    ];

    public function buscarPorCedula(string $cedula): ?array
    {
        return $this->where('cedula', $cedula)->first();
    }

    /**
     * Registra o reutiliza una persona identificada.
     * Si proporciona cédula, evita duplicar el registro; si solo proporciona nombre,
     * crea un registro sin cédula (NULL).
     */
    public function guardarOReutilizar(?string $cedula, ?string $nombre): ?int
    {
        $cedula = $cedula !== null ? trim($cedula) : '';
        $nombre = $nombre !== null ? trim($nombre) : '';

        if ($cedula === '' && $nombre === '') {
            return null;
        }

        if ($cedula !== '') {
            $existente = $this->buscarPorCedula($cedula);
            if ($existente) {
                if ($nombre !== '' && $nombre !== $existente['nombre']) {
                    $this->update($existente['id'], ['nombre' => $nombre]);
                }
                return (int) $existente['id'];
            }
        }

        $this->insert([
            'cedula' => $cedula !== '' ? $cedula : null,
            'nombre' => $nombre !== '' ? $nombre : null,
        ]);

        return (int) $this->getInsertID();
    }
}
