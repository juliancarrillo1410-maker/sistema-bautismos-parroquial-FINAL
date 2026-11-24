<?php

namespace Database\Seeders;

use App\Models\Configuracion;
use Illuminate\Database\Seeder;

/**
 * Seeder de producción: solo crea la configuración inicial vacía.
 * NO inserta bautizados. Los datos ficticios están en DatosDemoSeeder.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Configuracion::query()->firstOrCreate([], ['nombre_sistema' => 'Sistema de Bautismos Parroquial']);
    }
}
