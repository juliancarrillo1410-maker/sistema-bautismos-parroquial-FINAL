<?php

namespace Tests\Feature;

use App\Models\Bautismo;
use App\Support\EstiloActa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActaTest extends TestCase
{
    use RefreshDatabase;

    private Bautismo $bautismo;

    protected function setUp(): void
    {
        parent::setUp();
        $this->bautismo = Bautismo::factory()->create([
            'nombres' => 'Sofía', 'apellido_paterno' => 'Lugo', 'apellido_materno' => 'Paredes',
            'nombre_padre' => 'Andrés Lugo Vera', 'nombre_madre' => 'Clara Paredes Ochoa',
            'fecha_bautismo' => '2023-12-03', 'lugar_bautismo' => 'Capilla de prueba', 'parroquia' => 'Parroquia de Prueba',
            'libro' => 7, 'pagina' => 88, 'acta' => 412,
        ]);
        $this->bautismo->padrinos()->createMany([
            ['nombre_completo' => 'Iván Ríos Soto', 'orden' => 1],
            ['nombre_completo' => 'Paola Cano Lima', 'orden' => 2],
        ]);
    }

    public function test_la_ficha_tiene_el_boton_generar_acta(): void
    {
        $this->get(route('bautismos.show', $this->bautismo))
            ->assertSee(route('bautismos.acta', $this->bautismo))
            ->assertSeeText('GENERAR ACTA');
    }

    public function test_genera_la_vista_previa_con_todos_los_datos(): void
    {
        $this->get(route('bautismos.acta', $this->bautismo))
            ->assertOk()
            ->assertSeeText(['Sofía Lugo Paredes', '3 de diciembre de 2023', 'Capilla de prueba', 'Parroquia de Prueba',
                'Andrés Lugo Vera', 'Clara Paredes Ochoa', 'Iván Ríos Soto', 'Paola Cano Lima', 'Imprimir'])
            ->assertSee('data-campo="libro">7<', false)
            ->assertSee('data-campo="pagina">88<', false)
            ->assertSee('data-campo="acta">412<', false);
    }

    public function test_la_plantilla_provisional_esta_identificada_como_tal(): void
    {
        $this->get(route('bautismos.acta', $this->bautismo))
            ->assertSeeText('Plantilla provisional — no corresponde al formato oficial de la parroquia')
            ->assertSeeText('No es un acta oficial');
    }

    public function test_siempre_usa_los_datos_actuales(): void
    {
        $this->get(route('bautismos.acta', $this->bautismo))->assertSeeText('Sofía Lugo Paredes');

        $this->put(route('bautismos.update', $this->bautismo), [
            'nombres' => 'Sofía Isabel', 'apellido_paterno' => 'Lugo', 'apellido_materno' => 'Paredes',
            'nombre_padre' => 'Andrés Lugo Vera', 'nombre_madre' => 'Clara Paredes Ochoa',
            'fecha_bautismo' => '2023-12-10', 'lugar_bautismo' => 'Capilla de prueba', 'parroquia' => 'Parroquia de Prueba',
            'libro' => 7, 'pagina' => 89, 'acta' => 412, 'padrinos' => ['Nuevo Padrino Ruiz'],
        ])->assertSessionHasNoErrors();

        $this->get(route('bautismos.acta', $this->bautismo))
            ->assertSeeText(['Sofía Isabel Lugo Paredes', '10 de diciembre de 2023', 'Nuevo Padrino Ruiz'])
            ->assertSee('data-campo="pagina">89<', false)
            ->assertDontSeeText('Iván Ríos Soto');
    }

    public function test_la_vista_de_impresion_es_independiente_de_la_interfaz_administrativa(): void
    {
        $html = $this->get(route('bautismos.acta', $this->bautismo))->getContent();

        // No incluye el menú lateral, el diálogo ni los scripts de la interfaz.
        $this->assertStringNotContainsString('menu-lateral', $html);
        $this->assertStringNotContainsString('Menú principal', $html);
        $this->assertStringNotContainsString('dialogo-confirmar', $html);
        $this->assertStringNotContainsString('resources/js/app.js', $html);
        $this->assertStringNotContainsString('resources/css/app.css', $html);

        // La barra de herramientas está marcada para ocultarse al imprimir.
        $this->assertMatchesRegularExpression('/class="barra-acta no-imprimir"/', $html);

        // Y la hoja de estilos de impresión realmente oculta esos elementos.
        $css = file_get_contents(resource_path('css/acta.css'));
        $this->assertMatchesRegularExpression('/@media print\s*\{[^@]*\.no-imprimir\s*\{\s*display:\s*none\s*!important;/s', $css);
    }

    public function test_no_supone_tamano_de_papel_mientras_no_se_configure(): void
    {
        $this->assertStringNotContainsString('@page', EstiloActa::css(config('acta')));
    }

    public function test_el_tamano_y_margenes_configurados_generan_reglas_page(): void
    {
        config([
            'acta.papel' => ['tamano' => '216mm 330mm', 'orientacion' => null],
            'acta.margenes' => ['superior' => '10mm', 'derecho' => '12mm', 'inferior' => '10mm', 'izquierdo' => '12mm'],
        ]);

        $this->get(route('bautismos.acta', $this->bautismo))
            ->assertSee('@page { size: 216mm 330mm; margin: 10mm 12mm 10mm 12mm; }', false)
            ->assertSee('--acta-ancho: 216mm;', false);
    }

    public function test_la_plantilla_posicionada_coloca_los_campos_configurados(): void
    {
        config([
            'acta.plantilla' => 'posicionada',
            'acta.papel' => ['tamano' => 'letter', 'orientacion' => null],
            'acta.campos' => ['nombre_completo' => ['arriba' => 60, 'izquierda' => 40, 'ancho' => 120]],
        ]);

        $this->get(route('bautismos.acta', $this->bautismo))
            ->assertOk()
            ->assertSee('data-campo="nombre_completo"', false)
            ->assertSee('top: 60mm;', false)
            ->assertSeeText('Sofía Lugo Paredes')
            ->assertDontSeeText('Plantilla provisional');
    }

    public function test_escapa_el_contenido_de_los_datos(): void
    {
        $this->bautismo->update(['nombres' => '<script>alert(1)</script>']);
        $this->get(route('bautismos.acta', $this->bautismo))
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;', false);
    }
}
