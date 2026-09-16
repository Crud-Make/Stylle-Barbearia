<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\Periodo;
use App\Models\Profissional;
use App\Models\RegraComissao;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RegraComissao>
 */
class RegraComissaoFactory extends Factory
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
        ];
    }

    /**
     * Comissão apurada por mês.
     */
    public function mensal(): static
    {
        return $this->state(fn (): array => ['periodo' => Periodo::Mensal]);
    }
}
