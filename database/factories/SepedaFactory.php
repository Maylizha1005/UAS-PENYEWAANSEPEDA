<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Sepeda;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Sepeda>
 */
class SepedaFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Sepeda::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'jenis_sepeda_id' => \App\Models\JenisSepeda::factory(),
            'stok' => $this->faker->numberBetween(1, 10),
            'status' => 'tersedia',
        ];
    }
}
