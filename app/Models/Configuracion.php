<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

/**
 * Identidad visual del sistema (una sola fila).
 */
class Configuracion extends Model
{
    protected $table = 'configuracion';

    protected $fillable = ['nombre_sistema', 'nombre_parroquia', 'logo_ruta'];

    /**
     * Devuelve la configuración actual, creándola si todavía no existe.
     * Se guarda en el contenedor para consultarla una sola vez por petición.
     */
    public static function actual(): self
    {
        if (app()->bound(self::class)) {
            return app(self::class);
        }

        if (! Schema::hasTable('configuracion')) {
            return new self(['nombre_sistema' => config('app.name')]);
        }

        $configuracion = self::query()->firstOrCreate([], [
            'nombre_sistema' => 'Sistema de Bautismos Parroquial',
        ]);
        app()->instance(self::class, $configuracion);

        return $configuracion;
    }

    public function tieneLogo(): bool
    {
        return $this->logo_ruta !== null;
    }
}
