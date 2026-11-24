<?php

namespace App\Support;

use Illuminate\Support\Str;

class Texto
{
    /**
     * Convierte un texto a minúsculas, sin acentos y con espacios simples.
     * Se usa para búsquedas y para comparar posibles duplicados.
     */
    public static function normalizar(?string $texto): string
    {
        $texto = Str::ascii((string) $texto);
        $texto = mb_strtolower($texto);
        $texto = preg_replace('/[^a-z0-9 ]+/', ' ', $texto);

        return trim(preg_replace('/\s+/', ' ', $texto));
    }

    /** Quita espacios sobrantes de un texto capturado por el usuario. */
    public static function limpiar(?string $texto): ?string
    {
        if ($texto === null) {
            return null;
        }
        $texto = trim(preg_replace('/\s+/u', ' ', $texto));

        return $texto === '' ? null : $texto;
    }
}
