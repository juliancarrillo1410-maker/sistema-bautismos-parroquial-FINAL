<?php

namespace Tests\Feature;

use App\Models\Configuracion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ConfiguracionTest extends TestCase
{
    use RefreshDatabase;

    public function test_actualiza_nombres_y_se_reflejan_en_la_interfaz(): void
    {
        $this->put(route('configuracion.update'), ['nombre_sistema' => 'Archivo Sacramental', 'nombre_parroquia' => 'Parroquia Ejemplo'])
            ->assertRedirect(route('configuracion.edit'))->assertSessionHas('exito');

        $this->get(route('dashboard'))->assertSeeText(['Archivo Sacramental', 'Parroquia Ejemplo']);
    }

    public function test_sube_sirve_y_quita_el_logotipo(): void
    {
        Storage::fake('local');

        $this->put(route('configuracion.update'), [
            'nombre_sistema' => 'Sistema', 'logo' => UploadedFile::fake()->image('logo.png', 200, 200),
        ])->assertSessionHasNoErrors();

        $ruta = Configuracion::first()->logo_ruta;
        Storage::disk('local')->assertExists($ruta);
        $this->get(route('dashboard'))->assertSee(route('configuracion.logo'));
        $this->get(route('configuracion.logo'))->assertOk();

        $this->put(route('configuracion.update'), ['nombre_sistema' => 'Sistema', 'quitar_logo' => 1]);
        Storage::disk('local')->assertMissing($ruta);
        $this->assertNull(Configuracion::first()->logo_ruta);
        $this->get(route('configuracion.logo'))->assertNotFound();
    }

    public function test_rechaza_archivos_que_no_son_imagenes_permitidas(): void
    {
        Storage::fake('local');

        $this->put(route('configuracion.update'), ['nombre_sistema' => 'Sistema', 'logo' => UploadedFile::fake()->create('logo.svg', 10, 'image/svg+xml')])
            ->assertSessionHasErrors('logo');
        $this->put(route('configuracion.update'), ['nombre_sistema' => 'Sistema', 'logo' => UploadedFile::fake()->create('virus.php', 10, 'application/x-php')])
            ->assertSessionHasErrors('logo');
        $this->put(route('configuracion.update'), ['nombre_sistema' => 'Sistema', 'logo' => UploadedFile::fake()->image('grande.png')->size(3000)])
            ->assertSessionHasErrors(['logo' => 'El logotipo no debe pesar más de 2 MB.']);

        $this->assertNull(Configuracion::first()?->logo_ruta);
    }

    public function test_el_nombre_del_sistema_es_obligatorio(): void
    {
        $this->put(route('configuracion.update'), ['nombre_sistema' => ''])
            ->assertSessionHasErrors(['nombre_sistema' => 'El campo nombre del sistema es obligatorio.']);
    }
}
