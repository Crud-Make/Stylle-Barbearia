<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\CategoriaServico;
use App\Models\Servico;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Servico>
 */
class ServicoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome' => fake()->unique()->words(3, true),
            'categoria' => CategoriaServico::Comum,
            'preco' => '35.00',
            'duracao_min' => 30,
            'ativo' => true,
        ];
    }

    /**
     * Serviço extra, somado a um corte.
     */
    public function extra(): static
    {
        return $this->state(fn (): array => ['categoria' => CategoriaServico::Extra]);
    }

    /**
     * Combo de serviços com preço próprio.
     */
    public function combo(): static
    {
        return $this->state(fn (): array => ['categoria' => CategoriaServico::Combo]);
    }
}
