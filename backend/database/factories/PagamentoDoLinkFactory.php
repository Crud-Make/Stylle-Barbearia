<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\OrigemAgendamento;
use App\Enums\StatusPagamento;
use App\Models\Agendamento;
use App\Models\PagamentoDoLink;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PagamentoDoLink>
 */
class PagamentoDoLinkFactory extends Factory
{
    /**
     * Pix pendente de um horário guardado, ainda sem cobrança no gateway.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'agendamento_id' => Agendamento::factory()->aguardandoPagamento(),
            'gateway' => 'falso',
            'cobranca_id' => null,
            'valor' => '45.00',
            'status' => StatusPagamento::Pendente,
            'expira_em' => now()->addMinutes(15),
        ];
    }

    /**
     * Pix já gerado no gateway, esperando o cliente pagar.
     */
    public function gerado(): static
    {
        return $this->state(fn (): array => [
            'cobranca_id' => 'falso_'.fake()->uuid(),
            'pix_copia_e_cola' => '00020101021226...6304ABCD',
        ]);
    }

    /**
     * Pix pago e horário confirmado.
     */
    public function pago(): static
    {
        return $this->gerado()->state(fn (): array => [
            'agendamento_id' => Agendamento::factory()->state(['origem' => OrigemAgendamento::Link]),
            'status' => StatusPagamento::Pago,
            'pago_em' => now(),
        ]);
    }
}
