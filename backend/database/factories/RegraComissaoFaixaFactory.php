<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\RegraComissao;
use App\Models\RegraComissaoFaixa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RegraComissaoFaixa>
 */
class RegraComissaoFaixaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'profissional_id' => RegraComissao::factory(),
            'a_partir_de' => 0,
            'percentual' => '40.00',
        ];
    }
}
