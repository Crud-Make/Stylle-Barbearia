<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\TipoMovimentoLoja;
use App\Enums\TipoProduto;
use App\Models\MovimentoLoja;
use App\Models\Produto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MovimentoLoja>
 */
class MovimentoLojaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'produto_id' => Produto::factory()->state(['tipo' => TipoProduto::Revenda]),
            'tipo' => TipoMovimentoLoja::Entrada,
            'quantidade' => 5,
            'venda_id' => null,
            'motivo' => null,
            'registrado_por' => null,
            'chave_idempotencia' => fake()->uuid(),
        ];
    }
}
