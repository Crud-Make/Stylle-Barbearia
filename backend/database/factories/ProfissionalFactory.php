<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\Papel;
use App\Models\Profissional;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Profissional>
 */
class ProfissionalFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome' => fake()->firstName(),
            'papel' => Papel::Barbeiro,
            'faz_atendimento' => true,
            'nivel' => fake()->numberBetween(1, 3),
            'ativo' => true,
        ];
    }

    /**
     * O dono da barbearia, que também atende.
     */
    public function dono(): static
    {
        return $this->state(fn (): array => ['papel' => Papel::Dono, 'faz_atendimento' => true, 'nivel' => null]);
    }

    /**
     * Uma atendente: cuida da agenda e do caixa, sem atender.
     */
    public function atendente(): static
    {
        return $this->state(fn (): array => ['papel' => Papel::Atendente, 'faz_atendimento' => false, 'nivel' => null]);
    }

    /**
     * Com salário fixo por mês (ex.: atendente de meio período).
     */
    public function comSalario(string $valor = '600.00'): static
    {
        return $this->state(fn (): array => ['salario_fixo' => $valor]);
    }

    /**
     * Profissional que saiu da equipe.
     */
    public function inativo(): static
    {
        return $this->state(fn (): array => ['ativo' => false]);
    }
}
