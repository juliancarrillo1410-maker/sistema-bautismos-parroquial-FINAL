<?php

namespace Tests\Feature;

use App\Models\Bautismo;
use App\Models\Padrino;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistroBautismoTest extends TestCase
{
    use RefreshDatabase;

    private function datos(array $cambios = []): array
    {
        return array_merge([
            'nombres' => 'Juan Pablo',
            'apellido_paterno' => 'Pérez',
            'apellido_materno' => 'Gómez',
            'nombre_padre' => 'Ricardo Pérez Luna',
            'nombre_madre' => 'Lucía Gómez Ríos',
            'fecha_bautismo' => '2024-05-12',
            'lugar_bautismo' => 'Templo principal',
            'parroquia' => 'Parroquia de Prueba',
            'libro' => 3,
            'pagina' => 45,
            'acta' => 128,
            'padrinos' => ['Ana Torres Díaz', 'Mario Ruiz León', 'Elena Soto Paz'],
        ], $cambios);
    }

    public function test_registra_un_bautizado_con_varios_padrinos(): void
    {
        $respuesta = $this->post(route('bautismos.store'), $this->datos());

        $bautismo = Bautismo::firstOrFail();
        $respuesta->assertRedirect(route('bautismos.show', $bautismo))->assertSessionHas('exito');
        $this->assertSame('Juan Pablo Pérez Gómez', $bautismo->nombre_completo);
        $this->assertSame('2024-05-12', $bautismo->fecha_bautismo->format('Y-m-d'));
        $this->assertSame([3, 45, 128], [$bautismo->libro, $bautismo->pagina, $bautismo->acta]);
        $this->assertSame(['Ana Torres Díaz', 'Mario Ruiz León', 'Elena Soto Paz'], $bautismo->padrinos->pluck('nombre_completo')->all());
        $this->assertSame([1, 2, 3], $bautismo->padrinos->pluck('orden')->all());
    }

    public function test_permite_registrar_sin_padrinos(): void
    {
        $this->post(route('bautismos.store'), $this->datos(['padrinos' => []]))->assertSessionHasNoErrors();
        $this->assertSame(0, Padrino::count());
    }

    public function test_valida_campos_obligatorios_con_mensajes_en_espanol(): void
    {
        $respuesta = $this->from(route('bautismos.create'))->post(route('bautismos.store'), [
            'nombres' => '   ', 'apellido_paterno' => '', 'apellido_materno' => '',
            'fecha_bautismo' => '', 'parroquia' => '', 'libro' => '', 'pagina' => '', 'acta' => '', 'padrinos' => [],
        ]);

        $respuesta->assertRedirect(route('bautismos.create'))->assertSessionHasErrors([
            'nombres' => 'El campo nombre(s) es obligatorio.',
            'apellido_paterno' => 'El campo apellido paterno es obligatorio.',
            'apellido_materno' => 'El campo apellido materno es obligatorio.',
            'fecha_bautismo' => 'El campo fecha del bautismo es obligatorio.',
            'parroquia' => 'El campo parroquia es obligatorio.',
            'libro' => 'El campo número de libro es obligatorio.',
        ]);
        $this->assertSame(0, Bautismo::count());
    }

    public function test_valida_fecha_y_numeros(): void
    {
        $this->post(route('bautismos.store'), $this->datos([
            'fecha_bautismo' => '2024-02-31', 'libro' => 'abc', 'pagina' => 0, 'acta' => -4,
        ]))->assertSessionHasErrors(['fecha_bautismo', 'libro', 'pagina', 'acta']);

        $this->post(route('bautismos.store'), $this->datos(['fecha_bautismo' => now()->addDay()->format('Y-m-d')]))
            ->assertSessionHasErrors(['fecha_bautismo' => 'La fecha del bautismo no puede ser posterior a hoy.']);

        $this->assertSame(0, Bautismo::count());
    }

    public function test_valida_cada_padrino_individualmente_y_no_guarda_nada(): void
    {
        $this->post(route('bautismos.store'), $this->datos(['padrinos' => ['Ana Torres', '  ', str_repeat('x', 201)]]))
            ->assertSessionHasErrors([
                'padrinos.1' => 'Escriba el nombre del padrino 2 o quite esa fila.',
                'padrinos.2' => 'El nombre del padrino 3 no debe superar 200 caracteres.',
            ]);

        $this->assertSame(0, Bautismo::count());
        $this->assertSame(0, Padrino::count());
    }

    public function test_muestra_la_ficha_completa(): void
    {
        $this->post(route('bautismos.store'), $this->datos());
        $bautismo = Bautismo::firstOrFail();

        $this->get(route('bautismos.show', $bautismo))
            ->assertOk()
            ->assertSeeText(['Juan Pablo Pérez Gómez', 'Ricardo Pérez Luna', 'Lucía Gómez Ríos', 'Ana Torres Díaz', 'Mario Ruiz León', 'Elena Soto Paz', '12 de mayo de 2024', 'Templo principal', 'Parroquia de Prueba', 'GENERAR ACTA']);
    }

    public function test_edita_un_registro_y_sus_padrinos(): void
    {
        $bautismo = Bautismo::factory()->conPadrinos(2)->create();

        $this->put(route('bautismos.update', $bautismo), $this->datos(['nombres' => 'María José', 'padrinos' => ['Solo Un Padrino']]))
            ->assertRedirect(route('bautismos.show', $bautismo))
            ->assertSessionHas('exito');

        $bautismo->refresh();
        $this->assertSame('María José', $bautismo->nombres);
        $this->assertSame(['Solo Un Padrino'], $bautismo->padrinos->pluck('nombre_completo')->all());
        $this->assertSame(1, Padrino::count(), 'Los padrinos anteriores no deben quedar huérfanos');
    }

    public function test_el_formulario_de_edicion_carga_los_datos(): void
    {
        $bautismo = Bautismo::factory()->conPadrinos(2)->create(['nombres' => 'Rosa']);
        $this->get(route('bautismos.edit', $bautismo))->assertOk()->assertSee('value="Rosa"', false);
    }

    public function test_formulario_de_registro_propone_la_parroquia_configurada(): void
    {
        \App\Models\Configuracion::actual()->update(['nombre_parroquia' => 'Parroquia Configurada']);
        $this->get(route('bautismos.create'))->assertOk()->assertSee('value="Parroquia Configurada"', false);
    }
}
