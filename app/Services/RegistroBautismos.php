<?php

namespace App\Services;

use App\Models\Bautismo;
use Illuminate\Support\Facades\DB;

/**
 * Guarda un bautismo junto con sus padrinos dentro de una transacción,
 * para que nunca quede un registro a medias.
 */
class RegistroBautismos
{
    /** @param list<string> $padrinos */
    public function guardar(Bautismo $bautismo, array $datos, array $padrinos): Bautismo
    {
        return DB::transaction(function () use ($bautismo, $datos, $padrinos) {
            $bautismo->fill($datos)->save();

            $bautismo->padrinos()->delete();
            foreach (array_values($padrinos) as $i => $nombre) {
                $bautismo->padrinos()->create(['nombre_completo' => $nombre, 'orden' => $i + 1]);
            }

            return $bautismo->load('padrinos');
        });
    }

    /** Elimina definitivamente un bautismo y sus padrinos. */
    public function eliminarDefinitivamente(Bautismo $bautismo): void
    {
        DB::transaction(function () use ($bautismo) {
            $bautismo->padrinos()->delete();
            $bautismo->forceDelete();
        });
    }
}
