<?php

namespace Tests\Feature;

use App\Models\Bautismo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusquedaBautismosTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Bautismo::factory()->create(['nombres' => 'José', 'apellido_paterno' => 'Núñez', 'apellido_materno' => 'Ávila', 'fecha_bautismo' => '2010-03-01', 'libro' => 1, 'pagina' => 10, 'acta' => 100]);
        Bautismo::factory()->create(['nombres' => 'Josefina', 'apellido_paterno' => 'Ramos', 'apellido_materno' => 'Cruz', 'fecha_bautismo' => '2015-07-20', 'libro' => 2, 'pagina' => 10, 'acta' => 200]);
        Bautismo::factory()->create(['nombres' => 'Carlos', 'apellido_paterno' => 'Mena', 'apellido_materno' => 'Lara', 'fecha_bautismo' => '2020-11-05', 'libro' => 2, 'pagina' => 33, 'acta' => 201]);
    }

    private function nombresEn($respuesta): array
    {
        return $respuesta->viewData('bautismos')->getCollection()->pluck('nombres')->sort()->values()->all();
    }

    public function test_busca_por_nombre_sin_importar_acentos_ni_mayusculas(): void
    {
        $this->assertEqualsCanonicalizing(['José'], $this->nombresEn($this->get(route('bautismos.index', ['q' => 'jose nunez']))));
        $this->assertEqualsCanonicalizing(['José', 'Josefina'], $this->nombresEn($this->get(route('bautismos.index', ['q' => 'JOSE']))));
        $this->assertEqualsCanonicalizing(['José'], $this->nombresEn($this->get(route('bautismos.index', ['q' => 'ávila']))));
    }

    public function test_filtra_por_rango_de_fechas(): void
    {
        $r = $this->get(route('bautismos.index', ['desde' => '2012-01-01', 'hasta' => '2019-12-31']));
        $this->assertEqualsCanonicalizing(['Josefina'], $this->nombresEn($r));

        $this->get(route('bautismos.index', ['desde' => '2020-01-01', 'hasta' => '2010-01-01']))
            ->assertSessionHasErrors(['hasta' => 'La fecha final debe ser igual o posterior a la fecha inicial.']);
    }

    public function test_busca_por_libro_pagina_y_acta(): void
    {
        $this->assertEqualsCanonicalizing(['Carlos', 'Josefina'], $this->nombresEn($this->get(route('bautismos.index', ['libro' => 2]))));
        $this->assertEqualsCanonicalizing(['José', 'Josefina'], $this->nombresEn($this->get(route('bautismos.index', ['pagina' => 10]))));
        $this->assertEqualsCanonicalizing(['Carlos'], $this->nombresEn($this->get(route('bautismos.index', ['acta' => 201]))));
    }

    public function test_combina_filtros(): void
    {
        $this->assertEqualsCanonicalizing(['Josefina'], $this->nombresEn($this->get(route('bautismos.index', ['libro' => 2, 'pagina' => 10]))));
        $this->assertEqualsCanonicalizing([], $this->nombresEn($this->get(route('bautismos.index', ['q' => 'carlos', 'libro' => 1]))));
    }

    public function test_ordena_por_fecha(): void
    {
        $r = $this->get(route('bautismos.index', ['orden' => 'fecha', 'dir' => 'desc']));
        $this->assertSame(['Carlos', 'Josefina', 'José'], $r->viewData('bautismos')->getCollection()->pluck('nombres')->all());
    }

    public function test_la_tabla_muestra_las_columnas_requeridas(): void
    {
        $this->get(route('bautismos.index'))->assertOk()
            ->assertSeeText(['Bautizado', 'Fecha', 'Padres', 'Libro', 'Página', 'Acta', 'Acciones', 'Núñez Ávila, José', '01/03/2010']);
    }

    public function test_pagina_los_resultados(): void
    {
        Bautismo::factory()->count(20)->create();
        $r = $this->get(route('bautismos.index'));
        $this->assertSame(15, $r->viewData('bautismos')->count());
        $this->assertSame(23, $r->viewData('bautismos')->total());
        $r->assertSee('Siguiente');
    }

    public function test_buscador_rapido_devuelve_json_con_enlace_a_la_ficha(): void
    {
        $jose = Bautismo::where('nombres', 'José')->first();

        $this->getJson(route('bautismos.buscar', ['q' => 'nuñez']))
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.nombre', 'José Núñez Ávila')
            ->assertJsonPath('0.url', route('bautismos.show', $jose));

        $this->getJson(route('bautismos.buscar', ['q' => 'j']))->assertExactJson([]);
    }
}
