<?php

namespace Tests\Feature;

use App\Models\Bautismo;
use App\Models\Padrino;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PapeleraTest extends TestCase
{
    use RefreshDatabase;

    public function test_eliminar_envia_a_la_papelera_sin_borrar_de_la_base(): void
    {
        $b = Bautismo::factory()->conPadrinos(2)->create();

        $this->delete(route('bautismos.destroy', $b))->assertRedirect(route('bautismos.index'))->assertSessionHas('exito');

        $this->assertSoftDeleted($b);
        $this->assertSame(0, Bautismo::count());
        $this->assertSame(1, Bautismo::withTrashed()->count());
        $this->assertSame(2, Padrino::where('bautismo_id', $b->id)->count(), 'Los padrinos se conservan en la papelera');
        $this->assertSame(0, $this->get(route('bautismos.index'))->viewData('bautismos')->total());
    }

    public function test_la_papelera_lista_los_eliminados(): void
    {
        $activo = Bautismo::factory()->create(['nombres' => 'Activo']);
        $eliminado = Bautismo::factory()->create(['nombres' => 'Eliminado']);
        $eliminado->delete();

        $r = $this->get(route('papelera.index'))->assertOk();
        $this->assertSame([$eliminado->id], $r->viewData('bautismos')->pluck('id')->all());
        $r->assertSeeText(['Restaurar', 'Eliminar definitivamente']);
    }

    public function test_la_ficha_de_un_eliminado_se_puede_consultar_pero_no_generar_su_acta(): void
    {
        $b = Bautismo::factory()->create();
        $b->delete();
        $this->get(route('bautismos.show', $b))->assertOk()->assertSeeText('está en la papelera')->assertDontSeeText('GENERAR ACTA');
        $this->get(route('bautismos.acta', $b))->assertNotFound();
        $this->get(route('bautismos.edit', $b))->assertNotFound();
    }

    public function test_restaura_un_registro_con_sus_padrinos(): void
    {
        $b = Bautismo::factory()->conPadrinos(3)->create();
        $b->delete();

        $this->patch(route('papelera.restaurar', $b))->assertRedirect(route('papelera.index'))->assertSessionHas('exito');

        $this->assertNotSoftDeleted($b);
        $this->assertCount(3, $b->fresh()->padrinos);
    }

    public function test_elimina_definitivamente_sin_dejar_padrinos_huerfanos(): void
    {
        $b = Bautismo::factory()->conPadrinos(2)->create();
        $otro = Bautismo::factory()->conPadrinos(1)->create();
        $b->delete();

        $this->delete(route('papelera.destruir', $b))->assertRedirect(route('papelera.index'))->assertSessionHas('exito');

        $this->assertDatabaseMissing('bautismos', ['id' => $b->id]);
        $this->assertSame(0, Padrino::where('bautismo_id', $b->id)->count());
        $this->assertSame(1, Padrino::count(), 'Los padrinos de otros registros no se tocan');
        $this->assertNotNull($otro->fresh());
    }

    public function test_no_se_puede_eliminar_definitivamente_un_registro_activo(): void
    {
        $b = Bautismo::factory()->create();
        $this->delete(route('papelera.destruir', $b))->assertNotFound();
        $this->assertNotNull($b->fresh());
    }

    public function test_la_llave_foranea_borra_padrinos_en_cascada(): void
    {
        $b = Bautismo::factory()->conPadrinos(2)->create();
        $b->forceDelete();
        $this->assertSame(0, Padrino::count());
    }

    public function test_las_acciones_destructivas_piden_confirmacion(): void
    {
        $b = Bautismo::factory()->create();
        $this->get(route('bautismos.index'))->assertSee('data-confirmar=', false);
        $b->delete();
        $this->get(route('papelera.index'))->assertSee('Esta acción NO se puede deshacer', false);
    }
}
