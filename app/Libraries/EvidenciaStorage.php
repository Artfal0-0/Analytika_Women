<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;

/**
 * Almacenamiento confidencial en servidor para evidencias de violencia de género.
 * Organiza los archivos en writable/uploads/evidencias/<codigo_caso>/ (fuera de public/).
 */
class EvidenciaStorage
{
    public static function getBasePath(): string
    {
        $configured = env('evidencias.basePath', '');
        if (is_string($configured) && trim($configured) !== '') {
            return rtrim(trim($configured), "\\/");
        }

        return rtrim(WRITEPATH, "\\/") . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'evidencias';
    }

    public static function sanitizarCodigoCaso(string $codigoCaso): string
    {
        $limpio = preg_replace('/[^A-Za-z0-9_-]/', '', trim($codigoCaso)) ?? '';

        return $limpio !== '' ? $limpio : 'caso_sin_codigo';
    }

    public static function asegurarCarpetaCaso(string $codigoCaso): string
    {
        $base = self::getBasePath();
        self::asegurarProteccionBase($base);

        $carpeta = $base . DIRECTORY_SEPARATOR . self::sanitizarCodigoCaso($codigoCaso);
        if (! is_dir($carpeta)) {
            @mkdir($carpeta, 0750, true);
        }

        return $carpeta;
    }

    private static function asegurarProteccionBase(string $base): void
    {
        if (! is_dir($base)) {
            @mkdir($base, 0750, true);
        }

        $htaccess = $base . DIRECTORY_SEPARATOR . '.htaccess';
        if (is_dir($base) && ! is_file($htaccess)) {
            @file_put_contents($htaccess, "Require all denied\nDeny from all\n");
        }

        $index = $base . DIRECTORY_SEPARATOR . 'index.html';
        if (is_dir($base) && ! is_file($index)) {
            @file_put_contents($index, '');
        }
    }

    /**
     * Guarda uno o varios archivos en la carpeta confidencial del caso.
     *
     * @param UploadedFile[] $archivos
     * @return array{carpeta: string, guardados: array<int, array<string, mixed>>}
     */
    public static function guardarEvidencias(string $codigoCaso, array $archivos): array
    {
        $carpeta   = self::asegurarCarpetaCaso($codigoCaso);
        $guardados = [];
        $indice    = 1;

        foreach ($archivos as $archivo) {
            if (! $archivo instanceof UploadedFile) {
                continue;
            }
            if ($archivo->getError() === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            if (! $archivo->isValid() || $archivo->hasMoved()) {
                continue;
            }

            $nombreOriginal = $archivo->getClientName();
            $extension      = pathinfo($nombreOriginal, PATHINFO_EXTENSION);
            $extLimpia      = preg_replace('/[^A-Za-z0-9]/', '', (string) $extension) ?? '';

            // Nombre aleatorio en disco para evitar exponer nombres originales o datos personales
            $token          = bin2hex(random_bytes(8));
            $nombreGuardado = sprintf(
                'evidencia_%s_%d_%s%s',
                date('YmdHis'),
                $indice,
                $token,
                $extLimpia !== '' ? '.' . strtolower($extLimpia) : ''
            );

            $mime = $archivo->getClientMimeType();
            $size = (int) $archivo->getSize();

            $archivo->move($carpeta, $nombreGuardado, true);

            $guardados[] = [
                'nombre_original' => $nombreOriginal,
                'ruta_completa'   => $carpeta . DIRECTORY_SEPARATOR . $nombreGuardado,
                'tipo_mime'       => $mime,
                'tamano_bytes'    => $size,
            ];

            $indice++;
        }

        return [
            'carpeta'   => $carpeta,
            'guardados' => $guardados,
        ];
    }

    /**
     * Valida que la ruta pertenezca al directorio autorizado de evidencias antes de descargar.
     */
    public static function resolverArchivoSeguro(string $rutaCompleta): ?string
    {
        $real = realpath($rutaCompleta);
        if ($real === false || ! is_file($real)) {
            return null;
        }

        $bases = [self::getBasePath()];
        $legacyWin = 'C:' . DIRECTORY_SEPARATOR . 'documentos' . DIRECTORY_SEPARATOR . 'evidencias';
        if (DIRECTORY_SEPARATOR === '\\' && is_dir($legacyWin)) {
            $bases[] = $legacyWin;
        }

        foreach ($bases as $base) {
            $realBase = realpath($base);
            if ($realBase !== false && str_starts_with(strtolower($real), strtolower($realBase . DIRECTORY_SEPARATOR))) {
                return $real;
            }
        }

        return null;
    }
}
