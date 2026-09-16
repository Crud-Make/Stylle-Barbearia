<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Caixa;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Caixa>
 */
class CaixaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'data' => today('America/Sao_Paulo'),
            'valor_abertura' => '100.00',
            'aberto_por' => User::factory(),
            'aberto_em' => now(),
        ];
    }

    /**
     * Caixa já fechado com o dinheiro contado.
     */
    public function fechado(string $valorContado = '100.00'): static
    {
        return $this->state(fn (array $atributos): array => [
            'valor_contado' => $valorContado,
            'fechado_por' => $atributos['aberto_por'],
            'fechado_em' => now(),
        ]);
    }
}
