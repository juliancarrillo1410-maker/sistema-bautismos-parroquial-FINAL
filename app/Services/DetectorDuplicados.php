<?php

namespace App\Services;

use App\Models\Bautismo;
use App\Support\Texto;
use Illuminate\Support\Collection;

/**
 * Busca registros que podrían corresponder a la misma persona o a la misma acta.
 * Nunca bloquea el guardado: solo informa para que el administrador decida.
 *
 * Criterios:
 *  1. Mismo libro, página y número de acta.
 *  2. Mismo nombre completo y misma fecha de bautismo.
 *  3. Mismo nombre completo y mismo nombre de la madre.
 * Se comparan textos normalizados (sin acentos ni mayúsculas) y se incluyen
 * los registros que están en la papelera.
 */
class DetectorDuplicados
{
    /**
     * @return Collection<int, array{bautismo: Bautismo, motivos: list<string>}>
     */
    public function buscar(array $datos, ?int $excluirId = null): Collection
    {
        $nombre = Texto::normalizar(trim(($datos['nombres'] ?? '').' '.($datos['apellido_paterno'] ?? '').' '.($datos['apellido_materno'] ?? '')));
        $madre = Texto::normalizar($datos['nombre_madre'] ?? '');

        $candidatos = Bautismo::withTrashed()
            ->when($excluirId, fn ($q) => $q->whereKeyNot($excluirId))
            ->where(function ($q) use ($datos, $nombre) {
                $q->where(fn ($q) => $q->where('libro', $datos['libro'] ?? null)
                    ->where('pagina', $datos['pagina'] ?? null)
                    ->where('acta', $datos['acta'] ?? null))
                    ->orWhere('nombre_busqueda', $nombre);
            })
            ->limit(20)
            ->get();

        return $candidatos->map(function (Bautismo $b) use ($datos, $nombre, $madre) {
            $motivos = [];
            if ($b->libro == ($datos['libro'] ?? null) && $b->pagina == ($datos['pagina'] ?? null) && $b->acta == ($datos['acta'] ?? null)) {
                $motivos[] = 'Mismo libro, página y número de acta';
            }
            if ($b->nombre_busqueda === $nombre) {
                if ($b->fecha_bautismo?->format('Y-m-d') === ($datos['fecha_bautismo'] ?? null)) {
                    $motivos[] = 'Mismo nombre y misma fecha de bautismo';
                }
                if ($madre !== '' && Texto::normalizar($b->nombre_madre) === $madre) {
                    $motivos[] = 'Mismo nombre y mismo nombre de la madre';
                }
            }

            return ['bautismo' => $b, 'motivos' => $motivos];
        })->filter(fn ($c) => $c['motivos'] !== [])->values();
    }

    /** Versión serializable para guardarla en la sesión y mostrarla en el formulario. */
    public function paraSesion(Collection $coincidencias): array
    {
        return $coincidencias->map(fn ($c) => [
            'id' => $c['bautismo']->id,
            'nombre' => $c['bautismo']->nombre_completo,
            'fecha' => $c['bautismo']->fecha_bautismo?->format('d/m/Y'),
            'padre' => $c['bautismo']->nombre_padre,
            'madre' => $c['bautismo']->nombre_madre,
            'libro' => $c['bautismo']->libro,
            'pagina' => $c['bautismo']->pagina,
            'acta' => $c['bautismo']->acta,
            'en_papelera' => $c['bautismo']->trashed(),
            'motivos' => $c['motivos'],
        ])->all();
    }
}
