<?php

namespace App\Http\Controllers;

use App\Http\Requests\BautismoRequest;
use App\Http\Requests\FiltroBautismosRequest;
use App\Models\Bautismo;
use App\Models\Configuracion;
use App\Services\DetectorDuplicados;
use App\Services\RegistroBautismos;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BautismoController extends Controller
{
    public function __construct(
        private readonly DetectorDuplicados $detector,
        private readonly RegistroBautismos $registro,
    ) {}

    public function index(FiltroBautismosRequest $request): View
    {
        $filtros = $request->filtros();
        $orden = $request->validated('orden') ?? 'nombre';
        $dir = $request->validated('dir') ?? 'asc';

        $bautismos = Bautismo::query()
            ->filtrar($filtros)
            ->ordenar($orden, $dir)
            ->paginate(15)
            ->withQueryString();

        return view('bautismos.index', compact('bautismos', 'filtros', 'orden', 'dir'));
    }

    /** Resultados para el buscador rápido del dashboard. */
    public function buscar(Request $request): JsonResponse
    {
        $texto = (string) $request->string('q')->limit(200, '');
        if (mb_strlen(trim($texto)) < 2) {
            return response()->json([]);
        }

        $resultados = Bautismo::query()
            ->buscarNombre($texto)
            ->ordenar('nombre', 'asc')
            ->limit(8)
            ->get()
            ->map(fn (Bautismo $b) => [
                'nombre' => $b->nombre_completo,
                'detalle' => $b->fecha_bautismo->format('d/m/Y')." · Libro {$b->libro}, pág. {$b->pagina}, acta {$b->acta}",
                'url' => route('bautismos.show', $b),
            ]);

        return response()->json($resultados);
    }

    public function create(): View
    {
        return view('bautismos.create', [
            'bautismo' => new Bautismo(['parroquia' => Configuracion::actual()->nombre_parroquia]),
        ]);
    }

    public function store(BautismoRequest $request): RedirectResponse
    {
        $datos = $request->datosBautismo();

        if ($respuesta = $this->advertirDuplicados($request, $datos)) {
            return $respuesta;
        }

        $bautismo = $this->registro->guardar(new Bautismo, $datos, $request->padrinos());

        return redirect()->route('bautismos.show', $bautismo)
            ->with('exito', 'El bautizado se registró correctamente.');
    }

    public function show(Bautismo $bautismo): View
    {
        $bautismo->load('padrinos');

        return view('bautismos.show', compact('bautismo'));
    }

    public function edit(Bautismo $bautismo): View
    {
        $bautismo->load('padrinos');

        return view('bautismos.edit', compact('bautismo'));
    }

    public function update(BautismoRequest $request, Bautismo $bautismo): RedirectResponse
    {
        $datos = $request->datosBautismo();

        if ($respuesta = $this->advertirDuplicados($request, $datos, $bautismo->id)) {
            return $respuesta;
        }

        $this->registro->guardar($bautismo, $datos, $request->padrinos());

        return redirect()->route('bautismos.show', $bautismo)
            ->with('exito', 'Los cambios se guardaron correctamente.');
    }

    /** Envía el registro a la papelera (no lo borra de la base de datos). */
    public function destroy(Bautismo $bautismo): RedirectResponse
    {
        $bautismo->delete();

        return redirect()->route('bautismos.index')
            ->with('exito', "«{$bautismo->nombre_completo}» se envió a la papelera. Puede restaurarlo desde ahí.");
    }

    /**
     * Si hay posibles duplicados y el administrador todavía no confirmó,
     * regresa al formulario mostrando las coincidencias.
     */
    private function advertirDuplicados(BautismoRequest $request, array $datos, ?int $excluirId = null): ?RedirectResponse
    {
        if ($request->boolean('confirmar_duplicado')) {
            return null;
        }

        $coincidencias = $this->detector->buscar($datos, $excluirId);
        if ($coincidencias->isEmpty()) {
            return null;
        }

        return back()->withInput()->with('duplicados', $this->detector->paraSesion($coincidencias));
    }
}
