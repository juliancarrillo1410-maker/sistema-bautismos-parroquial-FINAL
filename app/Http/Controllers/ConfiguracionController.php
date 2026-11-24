<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConfiguracionRequest;
use App\Models\Configuracion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ConfiguracionController extends Controller
{
    private const DISCO = 'local';

    public function edit(): View
    {
        return view('configuracion.edit', ['configuracion' => Configuracion::actual()]);
    }

    public function update(ConfiguracionRequest $request): RedirectResponse
    {
        $configuracion = Configuracion::actual();
        $configuracion->fill($request->safe()->only(['nombre_sistema', 'nombre_parroquia']));

        if ($request->boolean('quitar_logo') || $request->hasFile('logo')) {
            if ($configuracion->logo_ruta) {
                Storage::disk(self::DISCO)->delete($configuracion->logo_ruta);
            }
            $configuracion->logo_ruta = null;
        }

        if ($request->hasFile('logo')) {
            $configuracion->logo_ruta = $request->file('logo')->store('identidad', self::DISCO);
        }

        $configuracion->save();

        return redirect()->route('configuracion.edit')->with('exito', 'La configuración se guardó correctamente.');
    }

    /** Sirve el logotipo guardado fuera de la carpeta pública. */
    public function logo(): BinaryFileResponse
    {
        $ruta = Configuracion::actual()->logo_ruta;
        abort_unless($ruta && Storage::disk(self::DISCO)->exists($ruta), 404);

        return response()->file(Storage::disk(self::DISCO)->path($ruta), [
            'Cache-Control' => 'no-cache',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
