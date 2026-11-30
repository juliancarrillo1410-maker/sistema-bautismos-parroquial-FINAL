<?php

namespace App\Http\Controllers;

use App\Http\Requests\ActasLoteRequest;
use App\Models\Bautismo;
use App\Services\DatosActa;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ActaController extends Controller
{
    public function __construct(private readonly DatosActa $datosActa) {}

    /** Vista previa imprimible del acta de un registro, con los datos actuales. */
    public function mostrar(Bautismo $bautismo): View
    {
        return $this->vista(collect([$bautismo]), route('bautismos.show', $bautismo), 'Volver a la ficha');
    }

    /**
     * Varias actas en un solo documento (una por hoja) para imprimirlas a la vez.
     * Los registros que estén en la papelera o ya no existan se omiten.
     */
    public function lote(ActasLoteRequest $request): View|RedirectResponse
    {
        $ids = $request->ids();
        $bautismos = Bautismo::query()->whereKey($ids)->get()
            ->sortBy(fn (Bautismo $b) => array_search($b->id, $ids, true))
            ->values();

        if ($bautismos->isEmpty()) {
            return redirect()->route('bautismos.index')
                ->with('error', 'Ninguno de los registros seleccionados está disponible para imprimir.');
        }

        return $this->vista($bautismos, route('bautismos.index'), 'Volver a bautizados', count($ids) - $bautismos->count());
    }

    private function vista($bautismos, string $volver, string $textoVolver, int $omitidos = 0): View
    {
        $plantilla = config('acta.plantilla', 'provisional');
        abort_unless(view()->exists("actas.plantillas.{$plantilla}"), 500, "No existe la plantilla de acta «{$plantilla}».");

        return view('actas.vista-previa', [
            'actas' => $bautismos->map(fn (Bautismo $b) => $this->datosActa->desde($b))->all(),
            'volver' => $volver,
            'textoVolver' => $textoVolver,
            'omitidos' => $omitidos,
            'plantilla' => $plantilla,
            'config' => config('acta'),
        ]);
    }
}
