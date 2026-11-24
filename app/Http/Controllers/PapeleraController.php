<?php

namespace App\Http\Controllers;

use App\Models\Bautismo;
use App\Services\RegistroBautismos;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PapeleraController extends Controller
{
    public function index(Request $request): View
    {
        $q = (string) $request->string('q')->limit(200, '');

        $bautismos = Bautismo::onlyTrashed()
            ->buscarNombre($q)
            ->orderByDesc('deleted_at')
            ->paginate(15)
            ->withQueryString();

        return view('papelera.index', compact('bautismos', 'q'));
    }

    public function restaurar(Bautismo $bautismo): RedirectResponse
    {
        abort_unless($bautismo->trashed(), 404);
        $bautismo->restore();

        return redirect()->route('papelera.index')
            ->with('exito', "«{$bautismo->nombre_completo}» se restauró correctamente.");
    }

    public function destruir(Bautismo $bautismo, RegistroBautismos $registro): RedirectResponse
    {
        // Solo se puede eliminar definitivamente lo que ya está en la papelera.
        abort_unless($bautismo->trashed(), 404);
        $nombre = $bautismo->nombre_completo;
        $registro->eliminarDefinitivamente($bautismo);

        return redirect()->route('papelera.index')
            ->with('exito', "«{$nombre}» se eliminó definitivamente.");
    }
}
