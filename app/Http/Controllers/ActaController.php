<?php

namespace App\Http\Controllers;

use App\Models\Bautismo;
use App\Services\DatosActa;
use Illuminate\View\View;

class ActaController extends Controller
{
    /** Vista previa imprimible del acta, construida con los datos actuales. */
    public function __invoke(Bautismo $bautismo, DatosActa $datosActa): View
    {
        $plantilla = config('acta.plantilla', 'provisional');
        abort_unless(view()->exists("actas.plantillas.{$plantilla}"), 500, "No existe la plantilla de acta «{$plantilla}».");

        return view('actas.vista-previa', [
            'bautismo' => $bautismo,
            'acta' => $datosActa->desde($bautismo),
            'plantilla' => $plantilla,
            'config' => config('acta'),
        ]);
    }
}
