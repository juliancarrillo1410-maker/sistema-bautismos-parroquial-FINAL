<?php

namespace App\Services;

use App\Models\Bautismo;
use App\Models\Configuracion;

/**
 * Reúne, a partir del registro ACTUAL en la base de datos, todos los valores
 * que una plantilla de acta puede necesitar. Nada se guarda: cada vista previa
 * vuelve a leer el registro.
 */
class DatosActa
{
    public function desde(Bautismo $bautismo): array
    {
        $bautismo = $bautismo->fresh('padrinos');
        $fecha = $bautismo->fecha_bautismo->locale('es');
        $padrinos = $bautismo->padrinos->pluck('nombre_completo')->all();
        $configuracion = Configuracion::actual();

        return [
            'nombre_completo' => $bautismo->nombre_completo,
            'nombres' => $bautismo->nombres,
            'apellido_paterno' => $bautismo->apellido_paterno,
            'apellido_materno' => $bautismo->apellido_materno,
            'nombre_padre' => $bautismo->nombre_padre,
            'nombre_madre' => $bautismo->nombre_madre,
            'padrinos' => $padrinos,
            'padrinos_texto' => $this->unirNombres($padrinos),
            'fecha' => $fecha->format('d/m/Y'),
            'fecha_larga' => $fecha->translatedFormat('j \d\e F \d\e Y'),
            'dia' => $fecha->format('j'),
            'mes' => $fecha->translatedFormat('F'),
            'anio' => $fecha->format('Y'),
            'lugar_bautismo' => $bautismo->lugar_bautismo,
            'parroquia' => $bautismo->parroquia,
            'sacerdote' => $bautismo->sacerdote,
            'libro' => $bautismo->libro,
            'pagina' => $bautismo->pagina,
            'acta' => $bautismo->acta,
            'configuracion_parroquia' => $configuracion->nombre_parroquia,
            'tiene_logo' => $configuracion->tieneLogo(),
        ];
    }

    private function unirNombres(array $nombres): string
    {
        if (count($nombres) <= 1) {
            return $nombres[0] ?? '';
        }
        $ultimo = array_pop($nombres);
        $conector = preg_match('/^(i|hi)/iu', $ultimo) ? ' e ' : ' y ';

        return implode(', ', $nombres).$conector.$ultimo;
    }
}
