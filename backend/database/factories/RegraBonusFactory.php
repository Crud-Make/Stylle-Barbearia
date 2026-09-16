<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\Periodo;
use App\Models\Profissional;
use App\Models\RegraBonus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RegraBonus>
 */
class RegraBonusFactory extends Factory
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
            'valor' => '100.00',
            'min_atendimentos' => 40,
            'min_produtos' => 5,
            'min_combos' => 3,
            'min_extras' => 3,
            'ativo' => false,
        ];
    }

    /**
     * Regra já confirmada pelo dono.
     */
    public function ativa(): static
    {
        return $this->state(fn (): array => ['ativo' => true]);
    }
}
