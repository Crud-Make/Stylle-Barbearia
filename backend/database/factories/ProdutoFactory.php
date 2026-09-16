<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\TipoProduto;
use App\Models\Produto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Produto>
 */
class ProdutoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome' => fake()->unique()->words(2, true),
            'tipo' => TipoProduto::Revenda,
            'preco' => '45.00',
            'comissao_percentual' => '10.00',
            'ativo' => true,
            'estoque' => null,
            'estoque_minimo' => 3,
        ];
    }

    /**
     * Produto do expositor: vendido sem vendedor nem comissão, com estoque contado.
     */
    public function expositor(): static
    {
        return $this->state(fn (): array => ['tipo' => TipoProduto::Expositor, 'preco' => '5.00', 'comissao_percentual' => null, 'estoque' => 10]);
    }
}
