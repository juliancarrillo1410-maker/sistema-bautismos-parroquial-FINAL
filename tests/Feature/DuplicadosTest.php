<?php

namespace Tests\Feature;

use App\Models\Bautismo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DuplicadosTest extends TestCase
{
    use RefreshDatabase;

    private Bautismo $existente;

    protected function setUp(): void
    {
        parent::setUp();
        $this->existente = Bautismo::factory()->create([
            'nombres' => 'Lucía', 'apellido_paterno' => 'Hernández', 'apellido_materno' => 'Mora',
            'nombre_madre' => 'Teresa Mora Gil', 'fecha_bautismo' => '2019-08-10', 'libro' => 5, 'pagina' => 12, 'acta' => 340,
        ]);
    }

    private function datos(array $cambios = []): array
    {
        return array_merge([
            'nombres' => 'Otra', 'apellido_paterno' => 'Persona', 'apellido_materno' => 'Distinta',
            'nombre_madre' => 'Alguien Más', 'fecha_bautismo' => '2021-01-01', 'parroquia' => 'Parroquia de Prueba',
            'libro' => 9, 'pagina' => 9, 'acta' => 9, 'padrinos' => ['Padrino Uno'],
        ], $cambios);
    }

    public function test_advierte_si_coinciden_libro_pagina_y_acta_y_no_guarda(): void
    {
        $this->from(route('bautismos.create'))
            ->post(route('bautismos.store'), $this->datos(['libro' => 5, 'pagina' => 12, 'acta' => 340]))
            ->assertRedirect(route('bautismos.create'))
            ->assertSessionHas('duplicados', fn ($d) => $d[0]['id'] === $this->existente->id
                && in_array('Mismo libro, página y número de acta', $d[0]['motivos'], true));

        $this->assertSame(1, Bautismo::count());
    }

    public function test_advierte_si_coinciden_nombre_y_fecha_aunque_cambien_acentos(): void
    {
        $this->post(route('bautismos.store'), $this->datos([
            'nombres' => 'LUCIA', 'apellido_paterno' => 'Hernandez', 'apellido_materno' => 'mora', 'fecha_bautismo' => '2019-08-10',
        ]))->assertSessionHas('duplicados', fn ($d) => $d[0]['motivos'] === ['Mismo nombre y misma fecha de bautismo']);
    }

    public function test_advierte_si_coinciden_nombre_y_madre(): void
    {
        $this->post(route('bautismos.store'), $this->datos([
            'nombres' => 'Lucía', 'apellido_paterno' => 'Hernández', 'apellido_materno' => 'Mora', 'nombre_madre' => 'teresa mora gil',
        ]))->assertSessionHas('duplicados');
    }

    public function test_el_formulario_muestra_la_advertencia_y_el_registro_coincidente(): void
    {
        $this->from(route('bautismos.create'))->followingRedirects()
            ->post(route('bautismos.store'), $this->datos(['libro' => 5, 'pagina' => 12, 'acta' => 340]))
            ->assertSeeText(['Posible registro duplicado', 'Lucía Hernández Mora', 'Guardar de todos modos'])
            ->assertSee('name="confirmar_duplicado" value="1"', false);
    }

    public function test_permite_continuar_si_el_administrador_confirma(): void
    {
        $this->post(route('bautismos.store'), $this->datos(['libro' => 5, 'pagina' => 12, 'acta' => 340, 'confirmar_duplicado' => 1]))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('exito');

        $this->assertSame(2, Bautismo::count());
    }

    public function test_no_advierte_sin_coincidencias_ni_contra_si_mismo_al_editar(): void
    {
        $this->post(route('bautismos.store'), $this->datos())->assertSessionMissing('duplicados');

        $this->put(route('bautismos.update', $this->existente), array_merge($this->existente->only([
            'nombres', 'apellido_paterno', 'apellido_materno', 'nombre_madre', 'libro', 'pagina', 'acta', 'parroquia',
        ]), ['fecha_bautismo' => '2019-08-10', 'padrinos' => []]))
            ->assertSessionMissing('duplicados')
            ->assertSessionHas('exito');
    }

    public function test_detecta_duplicados_que_estan_en_la_papelera(): void
    {
        $this->existente->delete();
        $this->post(route('bautismos.store'), $this->datos(['libro' => 5, 'pagina' => 12, 'acta' => 340]))
            ->assertSessionHas('duplicados', fn ($d) => $d[0]['en_papelera'] === true);
    }
}
