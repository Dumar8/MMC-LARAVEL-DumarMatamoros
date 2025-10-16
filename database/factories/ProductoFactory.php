<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Categoria;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Producto>
 */
class ProductoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'categoria_id' => Categoria::factory(),       // crea una categoría asociada
            'nombre' => $this->faker->unique()->words(3, true), // nombre compuesto
            'sku' => strtoupper($this->faker->unique()->bothify('SKU-####')), // SKU único
            'precio' => $this->faker->randomFloat(2, 10, 2000), // precio entre 10 y 2000
            'stock' => $this->faker->numberBetween(0, 500),     // stock entre 0 y 500
            'activo' => $this->faker->boolean(),
        ];
    }
}