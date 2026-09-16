<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\StatusAgendamento;
use App\Models\Agendamento;
use App\Models\Cliente;
use App\Models\Profissional;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Agendamento>
 */
class AgendamentoFactory extends Factory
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
            'cliente_id' => Cliente::factory(),
            'inicio' => now()->addDay()->setTime(10, 0),
            'fim' => now()->addDay()->setTime(10, 30),
            'status' => StatusAgendamento::Agendado,
            'observacao' => null,
        ];
    }

    /**
     * Horário que virou atendimento.
     */
    public function atendido(): static
    {
        return $this->state(fn (): array => ['status' => StatusAgendamento::Atendido]);
    }

    /**
     * Horário cancelado: libera a agenda.
     */
    public function cancelado(): static
    {
        return $this->state(fn (): array => ['status' => StatusAgendamento::Cancelado]);
    }
}
