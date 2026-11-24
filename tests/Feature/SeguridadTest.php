<?php

namespace Tests\Feature;

use App\Models\Bautismo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeguridadTest extends TestCase
{
    use RefreshDatabase;

    public function test_rechaza_peticiones_desde_otra_computadora(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '192.168.1.50'])
            ->get(route('dashboard'))
            ->assertForbidden()
            ->assertSeeText('solo puede utilizarse desde la computadora de la parroquia');
    }

    public function test_acepta_peticiones_locales_ipv4_e_ipv6(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])->get(route('dashboard'))->assertOk();
        $this->withServerVariables(['REMOTE_ADDR' => '::1'])->get(route('dashboard'))->assertOk();
    }

    public function test_los_formularios_incluyen_token_csrf(): void
    {
        $this->get(route('bautismos.create'))->assertSee('name="_token"', false);
        $this->get(route('configuracion.edit'))->assertSee('name="_token"', false);
    }

    public function test_la_busqueda_no_permite_inyeccion_sql(): void
    {
        Bautismo::factory()->count(2)->create();
        $this->get(route('bautismos.index', ['q' => "' OR 1=1 --"]))->assertOk()
            ->assertViewHas('bautismos', fn ($p) => $p->total() === 0);
        $this->assertSame(2, Bautismo::count());
    }

    public function test_los_datos_se_escapan_en_la_interfaz(): void
    {
        $b = Bautismo::factory()->create(['nombres' => '<img src=x onerror=alert(1)>']);
        $this->get(route('bautismos.show', $b))->assertDontSee('<img src=x onerror=alert(1)>', false);
        $this->get(route('bautismos.index'))->assertDontSee('<img src=x onerror=alert(1)>', false);
    }

    public function test_registro_inexistente_muestra_pagina_404_en_espanol(): void
    {
        $this->get('/bautismos/999999')->assertNotFound()->assertSeeText('Página no encontrada');
    }
}
