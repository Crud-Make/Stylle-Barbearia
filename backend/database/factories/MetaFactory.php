<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\Periodo;
use App\Models\Meta;
use App\Models\Profissional;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Meta>
 */
class MetaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'profissional_id' => Profissional::factory(),
            'periodo' => Periodo::Semanal,
            'atendimentos' => fake()->numberBetween(20, 80),
        ];
    }

    /**
     * Meta da barbearia inteira, sem profissional.
     */
    public function daBarbearia(): static
    {
        return $this->state(fn (): array => ['profissional_id' => null]);
    }
}
