<?php

namespace App\Models;

use CodeIgniter\Model;

class ResultadoEncuestaModel extends Model
{
    protected $table         = 'resultado_encuesta';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'codigo_caso',
        'persona_id',
        'usuario_registro_id',
        'es_anonimo',
        'edad',
        'sexo',
        'genero',
        'ciudad',
        'provincia',
        'region',
        'anio',
        'respuestas_si',
        'puntaje_calificacion',
        'nivel_riesgo',
        'ruta_evidencias',
    ];

    /**
     * Genera un código de caso único y confidencial para el registro.
     */
    public static function generarCodigoCaso(int $anio, int $id): string
    {
        return sprintf('RS-%d-%05d', $anio, $id);
    }

    /**
     * Calcula calificación y nivel de riesgo orientativo según respuestas "Si".
     *
     * @return array{total_si_no: int, respuestas_si: int, puntaje: float, nivel_riesgo: string}
     */
    public static function calcularRiesgo(int $totalSiNo, int $respuestasSi): array
    {
        if ($totalSiNo <= 0) {
            return [
                'total_si_no'   => 0,
                'respuestas_si' => 0,
                'puntaje'       => 0.0,
                'nivel_riesgo'  => 'Bajo',
            ];
        }

        $puntaje = round(($respuestasSi / $totalSiNo) * 100, 2);

        if ($puntaje >= 66.67) {
            $nivel = 'Alto';
        } elseif ($puntaje >= 33.34) {
            $nivel = 'Medio';
        } else {
            $nivel = 'Bajo';
        }

        return [
            'total_si_no'   => $totalSiNo,
            'respuestas_si' => $respuestasSi,
            'puntaje'       => $puntaje,
            'nivel_riesgo'  => $nivel,
        ];
    }

    private function aplicarFiltros($builder, array $filtros, bool $conPersonas = false)
    {
        if (! empty($filtros['fecha_desde'])) {
            $builder->where('resultado_encuesta.created_at >=', $filtros['fecha_desde'] . ' 00:00:00');
        }
        if (! empty($filtros['fecha_hasta'])) {
            $builder->where('resultado_encuesta.created_at <=', $filtros['fecha_hasta'] . ' 23:59:59');
        }
        if (! empty($filtros['provincia'])) {
            $builder->where('resultado_encuesta.provincia', $filtros['provincia']);
        }
        if (! empty($filtros['region'])) {
            $builder->where('resultado_encuesta.region', $filtros['region']);
        }
        if (! empty($filtros['nivel_riesgo'])) {
            $builder->where('resultado_encuesta.nivel_riesgo', $filtros['nivel_riesgo']);
        }
        if (! empty($filtros['busqueda'])) {
            $q = trim((string) $filtros['busqueda']);
            $builder->groupStart()
                ->like('resultado_encuesta.codigo_caso', $q)
                ->orLike('resultado_encuesta.ciudad', $q);
            if ($conPersonas) {
                $builder->orLike('personas.cedula', $q)
                    ->orLike('personas.nombre', $q);
            }
            $builder->groupEnd();
        }

        return $builder;
    }

    public function buscarRegistros(array $filtros = []): array
    {
        $builder = $this->db->table($this->table)
            ->select('resultado_encuesta.*, personas.cedula, personas.nombre, COUNT(evidencias_encuesta.id) AS total_evidencias')
            ->join('personas', 'personas.id = resultado_encuesta.persona_id', 'left')
            ->join('evidencias_encuesta', 'evidencias_encuesta.resultado_encuesta_id = resultado_encuesta.id', 'left')
            ->groupBy('resultado_encuesta.id')
            ->orderBy('resultado_encuesta.created_at', 'DESC')
            ->orderBy('resultado_encuesta.id', 'DESC');

        $this->aplicarFiltros($builder, $filtros, true);

        return $builder->get()->getResultArray();
    }

    public function obtenerDetalle(int $id): ?array
    {
        $row = $this->db->table($this->table)
            ->select('resultado_encuesta.*, personas.cedula, personas.nombre')
            ->join('personas', 'personas.id = resultado_encuesta.persona_id', 'left')
            ->where('resultado_encuesta.id', $id)
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    public function obtenerResumenEstadistico(array $filtros = []): array
    {
        $base = function () use ($filtros) {
            $b = $this->db->table($this->table);
            return $this->aplicarFiltros($b, $filtros, false);
        };

        $totales = $base()
            ->select('COUNT(*) AS total, AVG(puntaje_calificacion) AS promedio_puntaje')
            ->get()
            ->getRowArray() ?? ['total' => 0, 'promedio_puntaje' => 0];

        $porRiesgo = $base()
            ->select('nivel_riesgo, COUNT(*) AS cantidad')
            ->groupBy('nivel_riesgo')
            ->get()
            ->getResultArray();

        $riesgoMapa = ['Bajo' => 0, 'Medio' => 0, 'Alto' => 0];
        foreach ($porRiesgo as $r) {
            $riesgoMapa[$r['nivel_riesgo']] = (int) $r['cantidad'];
        }

        $porProvincia = $base()
            ->select('provincia, COUNT(*) AS cantidad, SUM(CASE WHEN nivel_riesgo = "Alto" THEN 1 ELSE 0 END) AS alto')
            ->groupBy('provincia')
            ->orderBy('cantidad', 'DESC')
            ->get()
            ->getResultArray();

        $porRegion = $base()
            ->select('region, COUNT(*) AS cantidad')
            ->groupBy('region')
            ->orderBy('cantidad', 'DESC')
            ->get()
            ->getResultArray();

        $porAnio = $base()
            ->select('anio, COUNT(*) AS cantidad, AVG(puntaje_calificacion) AS promedio_puntaje')
            ->groupBy('anio')
            ->orderBy('anio', 'ASC')
            ->get()
            ->getResultArray();

        $porGenero = $base()
            ->select('genero, COUNT(*) AS cantidad')
            ->groupBy('genero')
            ->orderBy('cantidad', 'DESC')
            ->get()
            ->getResultArray();

        return [
            'total'            => (int) ($totales['total'] ?? 0),
            'promedio_puntaje' => round((float) ($totales['promedio_puntaje'] ?? 0), 2),
            'por_riesgo'       => $riesgoMapa,
            'por_provincia'    => $porProvincia,
            'por_region'       => $porRegion,
            'por_anio'         => $porAnio,
            'por_genero'       => $porGenero,
        ];
    }

    public function obtenerAniosDisponibles(): array
    {
        $rows = $this->db->table($this->table)
            ->select('anio')
            ->distinct()
            ->orderBy('anio', 'DESC')
            ->get()
            ->getResultArray();

        return array_map(static fn ($r) => (int) $r['anio'], $rows);
    }
}
