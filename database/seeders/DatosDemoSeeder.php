<?php

namespace Database\Seeders;

use App\Models\Bautismo;
use Illuminate\Database\Seeder;

/**
 * Carga 40 bautizados FICTICIOS para probar el sistema.
 * Úsese solo en una base de datos de demostración, nunca en la base real:
 *   php artisan db:seed --class=DatosDemoSeeder
 */
class DatosDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction() && ! $this->command?->confirm('Esto agrega 40 registros FICTICIOS. ¿Continuar?', false)) {
            return;
        }

        Bautismo::factory()->count(40)->conPadrinos(2)->create();
    }
}
