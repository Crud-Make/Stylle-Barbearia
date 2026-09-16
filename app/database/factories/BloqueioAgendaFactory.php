<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\BloqueioAgenda;
use App\Models\Profissional;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BloqueioAgenda>
 */
class BloqueioAgendaFactory extends Factory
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
            'inicio' => now()->addDay()->setTime(14, 0),
            'fim' => now()->addDay()->setTime(16, 0),
            'motivo' => 'Consulta médica',
        ];
    }
}
