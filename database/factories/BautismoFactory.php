<?php

namespace Database\Factories;

use App\Models\Bautismo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Datos FICTICIOS para pruebas y demostración. Nunca representan personas reales.
 *
 * @extends Factory<Bautismo>
 */
class BautismoFactory extends Factory
{
    protected $model = Bautismo::class;

    public function definition(): array
    {
        return [
            'nombres' => $this->faker->firstName(),
            'apellido_paterno' => $this->faker->lastName(),
            'apellido_materno' => $this->faker->lastName(),
            'nombre_padre' => $this->faker->firstNameMale().' '.$this->faker->lastName().' '.$this->faker->lastName(),
            'nombre_madre' => $this->faker->firstNameFemale().' '.$this->faker->lastName().' '.$this->faker->lastName(),
            'fecha_bautismo' => $this->faker->dateTimeBetween('-60 years', 'now')->format('Y-m-d'),
            'lugar_bautismo' => 'Templo de prueba',
            'parroquia' => 'Parroquia Ficticia de Ejemplo',
            'sacerdote' => 'Pbro. '.$this->faker->firstNameMale().' '.$this->faker->lastName(),
            'libro' => $this->faker->numberBetween(1, 40),
            'pagina' => $this->faker->numberBetween(1, 300),
            'acta' => $this->faker->numberBetween(1, 2000),
        ];
    }

    public function conPadrinos(int $cantidad = 2): static
    {
        return $this->afterCreating(function (Bautismo $b) use ($cantidad) {
            for ($i = 1; $i <= $cantidad; $i++) {
                $b->padrinos()->create(['nombre_completo' => $this->faker->name(), 'orden' => $i]);
            }
        });
    }
}
