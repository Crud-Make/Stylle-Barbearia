<?php

declare(strict_types=1);

use App\Enums\Papel;
use App\Http\Controllers\Cadastros\JornadaController;
use App\Http\Requests\Cadastros\SalvarJornadaRequest;
use App\Models\HorarioTrabalho;
use App\Models\Profissional;
use App\Queries\Cadastros\JornadaDoProfissionalQuery;
use Inertia\Testing\AssertableInertia as Assert;

covers(JornadaDoProfissionalQuery::class, JornadaController::class, SalvarJornadaRequest::class);

/**
 * Semana inteira de folga, com os dias pedidos sobrescritos.
 *
 * @param  array<int, array<string, string>>  $trabalhados  dia_semana => campos
 * @return array<string, mixed>
 */
function semana(array $trabalhados = []): array
{
    return ['dias' => array_map(fn (int $dia): array => [
        'dia_semana' => (string) $dia,
        ...(isset($trabalhados[$dia]) ? ['trabalha' => '1', ...$trabalhados[$dia]] : []),
    ], [1, 2, 3, 4, 5, 6, 0])];
}

it('mostra os sete dias da jornada na edição e salva a semana nova', function () {
    $dono = usuarioDaEquipe(Papel::Dono);
    $eduardo = Profissional::factory()->create();
    HorarioTrabalho::factory()->for($eduardo)->create(['dia_semana' => 3, 'inicio' => '09:00', 'fim' => '20:00', 'almoco_inicio' => null, 'almoco_fim' => null]);

    $this->actingAs($dono)->get(route('profissionais.edit', $eduardo))
        ->assertInertia(fn (Assert $page) => $page
            ->has('jornada', 7)
            ->where('jornada.0.diaSemana', 1)
            ->where('jornada.0.trabalha', false)
            ->where('jornada.2.inicio', '09:00')
            ->where('jornada.2.fim', '20:00')
            ->where('jornada.6.diaSemana', 0));

    $this->actingAs($dono)->put(route('profissionais.jornada', $eduardo), semana([
        1 => ['inicio' => '08:00', 'fim' => '19:00', 'almoco_inicio' => '12:00', 'almoco_fim' => '13:00'],
        6 => ['inicio' => '08:00', 'fim' => '14:00', 'almoco_inicio' => '', 'almoco_fim' => ''],
    ]))->assertRedirect(route('profissionais.edit', $eduardo));

    $salvos = HorarioTrabalho::query()->where('profissional_id', $eduardo->id)->orderBy('dia_semana')->get();
    expect($salvos->pluck('dia_semana')->all())->toBe([1, 6])
        ->and(substr($salvos[0]->inicio, 0, 5))->toBe('08:00')
        ->and(substr((string) $salvos[0]->almoco_fim, 0, 5))->toBe('13:00')
        ->and($salvos[1]->almoco_inicio)->toBeNull();
});

it('recusa saída antes da entrada e almoço fora da jornada', function () {
    $eduardo = Profissional::factory()->create();

    $this->actingAs(usuarioDaEquipe(Papel::Dono))->put(route('profissionais.jornada', $eduardo), semana([
        1 => ['inicio' => '19:00', 'fim' => '09:00'],
        2 => ['inicio' => '09:00', 'fim' => '18:00', 'almoco_inicio' => '12:00', 'almoco_fim' => '19:00'],
        3 => ['inicio' => '09:00', 'fim' => '18:00', 'almoco_inicio' => '12:00'],
    ]))->assertSessionHasErrors([
        'dias.0.fim' => 'A saída precisa ser depois da entrada.',
        'dias.1.almoco_fim' => 'O almoço precisa terminar até a saída.',
        'dias.2.almoco_fim' => 'Informe o fim do almoço.',
    ]);
});

it('deixa só o dono mudar a jornada', function () {
    $eduardo = Profissional::factory()->create();

    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->put(route('profissionais.jornada', $eduardo), semana())->assertForbidden();
});
