<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\JenisSepeda;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\JenisSepeda>
 */
class JenisSepedaFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = JenisSepeda::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => $this->faker->word(),
            'tarif_per_jam' => $this->faker->numberBetween(5000, 20000),
        ];
    }
}
