<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\EventoDePagamento;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EventoDePagamento>
 */
class EventoDePagamentoFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $cobranca = 'falso_'.fake()->uuid();

        return [
            'gateway' => 'falso',
            'cobranca_id' => $cobranca,
            'evento' => 'pago',
            'payload' => ['evento' => 'pago', 'cobranca_id' => $cobranca],
        ];
    }
}
