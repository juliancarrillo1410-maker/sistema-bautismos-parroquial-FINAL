<?php

namespace Tests\Unit;

use App\Support\EstiloActa;
use App\Support\Texto;
use PHPUnit\Framework\TestCase;

class TextoTest extends TestCase
{
    public function test_normaliza_acentos_mayusculas_y_espacios(): void
    {
        $this->assertSame('jose maria nunez avila', Texto::normalizar('  JOSÉ  María   Núñez-Ávila '));
        $this->assertSame('', Texto::normalizar(null));
    }

    public function test_limpia_espacios_y_convierte_vacios_en_null(): void
    {
        $this->assertSame('Ana  Ruiz', str_replace(' ', '  ', Texto::limpiar("  Ana \t Ruiz ")));
        $this->assertNull(Texto::limpiar('   '));
    }

    public function test_calcula_dimensiones_del_papel(): void
    {
        $this->assertNull(EstiloActa::dimensiones(['papel' => ['tamano' => null]]));
        $this->assertSame([215.9, 279.4], EstiloActa::dimensiones(['papel' => ['tamano' => 'letter']]));
        $this->assertSame([297, 210], EstiloActa::dimensiones(['papel' => ['tamano' => 'A4', 'orientacion' => 'landscape']]));
        $this->assertSame([216.0, 340.0], EstiloActa::dimensiones(['papel' => ['tamano' => '216mm 340mm']]));
    }
}
