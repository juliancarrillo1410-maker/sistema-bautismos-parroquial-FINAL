<?php

namespace Tests\Feature;

use App\Models\Bautismo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private function total(): int
    {
        return $this->get(route('dashboard'))->assertOk()->viewData('total');
    }

    public function test_muestra_los_elementos_principales(): void
    {
        $this->get(route('dashboard'))->assertOk()
            ->assertSeeText(['Total de bautizados registrados', 'Buscar un bautizado', 'Registrar bautizado'])
            ->assertSee(route('bautismos.create'))
            ->assertSee('data-buscador-rapido', false);
    }

    public function test_el_total_se_actualiza_al_registrar_eliminar_y_restaurar(): void
    {
        $this->assertSame(0, $this->total());

        Bautismo::factory()->count(3)->create();
        $this->assertSame(3, $this->total());

        $b = Bautismo::first();
        $this->delete(route('bautismos.destroy', $b));
        $this->assertSame(2, $this->total(), 'Los registros de la papelera no cuentan');

        $this->patch(route('papelera.restaurar', $b));
        $this->assertSame(3, $this->total());
    }
}
