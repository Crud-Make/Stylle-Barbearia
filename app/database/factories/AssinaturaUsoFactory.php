<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Assinatura;
use App\Models\AssinaturaUso;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AssinaturaUso>
 */
class AssinaturaUsoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'assinatura_id' => Assinatura::factory(),
            'data' => today(),
            'atendimento_id' => null,
        ];
    }
}
