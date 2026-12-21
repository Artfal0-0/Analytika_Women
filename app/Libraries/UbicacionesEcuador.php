<?php

namespace App\Libraries;

/**
 * Catálogo de provincias y regiones del Ecuador para registro y estadística territorial.
 */
class UbicacionesEcuador
{
    public const REGIONES = [
        'Sierra',
        'Costa',
        'Amazonía',
        'Insular',
    ];

    public const PROVINCIAS_POR_REGION = [
        'Azuay'                          => 'Sierra',
        'Bolívar'                        => 'Sierra',
        'Cañar'                          => 'Sierra',
        'Carchi'                         => 'Sierra',
        'Chimborazo'                     => 'Sierra',
        'Cotopaxi'                       => 'Sierra',
        'El Oro'                         => 'Costa',
        'Esmeraldas'                     => 'Costa',
        'Galápagos'                      => 'Insular',
        'Guayas'                         => 'Costa',
        'Imbabura'                       => 'Sierra',
        'Loja'                           => 'Sierra',
        'Los Ríos'                       => 'Costa',
        'Manabí'                         => 'Costa',
        'Morona Santiago'                => 'Amazonía',
        'Napo'                           => 'Amazonía',
        'Orellana'                       => 'Amazonía',
        'Pastaza'                        => 'Amazonía',
        'Pichincha'                      => 'Sierra',
        'Santa Elena'                    => 'Costa',
        'Santo Domingo de los Tsáchilas' => 'Costa',
        'Sucumbíos'                      => 'Amazonía',
        'Tungurahua'                     => 'Sierra',
        'Zamora Chinchipe'               => 'Amazonía',
    ];

    public static function obtenerProvincias(): array
    {
        return array_keys(self::PROVINCIAS_POR_REGION);
    }

    public static function obtenerRegionDeProvincia(string $provincia): string
    {
        return self::PROVINCIAS_POR_REGION[$provincia] ?? 'Sierra';
    }
}
