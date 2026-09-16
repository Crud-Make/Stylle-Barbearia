<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\HorarioTrabalho;
use App\Models\Profissional;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HorarioTrabalho>
 */
class HorarioTrabalhoFactory extends Factory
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
            'dia_semana' => fake()->numberBetween(1, 6),
            'inicio' => '09:00',
            'fim' => '19:00',
            'almoco_inicio' => '12:00',
            'almoco_fim' => '13:00',
        ];
    }

    /**
     * Jornada corrida, sem intervalo de almoço.
     */
    public function semAlmoco(): static
    {
        return $this->state(fn (): array => ['almoco_inicio' => null, 'almoco_fim' => null]);
    }
}
