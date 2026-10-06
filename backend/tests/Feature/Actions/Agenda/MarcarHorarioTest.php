<?php

declare(strict_types=1);

use App\Actions\Agenda\MarcarHorario;
use App\Data\Agenda\MarcarHorarioData;
use App\Data\SalvarClienteData;
use App\Exceptions\HorarioIndisponivel;
use App\Models\Agendamento;
use App\Models\BloqueioAgenda;
use App\Models\Cliente;
use App\Models\EstiloDeCorte;
use App\Models\HorarioTrabalho;
use App\Models\Profissional;
use App\Models\Servico;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;

covers(MarcarHorario::class);

/** Quarta-feira, 16/09/2026, com jornada das 09h às 19h. */
function marcacao(Profissional $profissional, string $hora, array $servicos, ?string $chave = null): MarcarHorarioData
{
    return new MarcarHorarioData(
        chaveIdempotencia: $chave ?? (string) Str::uuid(),
        profissionalId: $profissional->id,
        clienteId: null,
        inicio: CarbonImmutable::parse("2026-09-16 {$hora}", 'America/Sao_Paulo'),
        servicoIds: array_map(fn (Servico $servico): string => $servico->id, $servicos),
        observacao: null,
    );
}

beforeEach(function () {
    $this->barbeiro = Profissional::factory()->create();
    HorarioTrabalho::factory()->for($this->barbeiro)->create(['dia_semana' => 3]);
    $this->corte = Servico::factory()->create(['duracao_min' => 30]);
    $this->barba = Servico::factory()->create(['duracao_min' => 30]);
});

it('marca com o fim somando as durações e não duplica no segundo envio', function () {
    $chave = (string) Str::uuid();

    $primeiro = app(MarcarHorario::class)->handle(marcacao($this->barbeiro, '10:00', [$this->corte, $this->barba], $chave));
    $segundo = app(MarcarHorario::class)->handle(marcacao($this->barbeiro, '10:00', [$this->corte, $this->barba], $chave));

    expect($segundo->id)->toBe($primeiro->id)
        ->and($primeiro->fim->setTimezone('America/Sao_Paulo')->format('H:i'))->toBe('11:00')
        ->and($primeiro->servicos()->count())->toBe(2)
        ->and(Agendamento::query()->count())->toBe(1);
});

it('marca na hora do almoço: o almoço não é fixo, o barbeiro escolhe quando parar', function () {
    $horario = app(MarcarHorario::class)->handle(marcacao($this->barbeiro, '12:00', [$this->corte, $this->barba]));

    expect($horario->fim->setTimezone('America/Sao_Paulo')->format('H:i'))->toBe('13:00');
});

it('guarda o corte do cardápio escolhido ao marcar', function () {
    $estilo = EstiloDeCorte::factory()->create();
    $dados = marcacao($this->barbeiro, '10:00', [$this->corte]);

    $horario = app(MarcarHorario::class)->handle(new MarcarHorarioData($dados->chaveIdempotencia, $dados->profissionalId, null, $dados->inicio, $dados->servicoIds, null, $estilo->id));

    expect($horario->refresh()->estilo_de_corte_id)->toBe($estilo->id);
});

it('recusa horário que não cabe na agenda do barbeiro', function (string $hora, string $mensagem) {
    Agendamento::factory()->for($this->barbeiro)->create([
        'inicio' => CarbonImmutable::parse('2026-09-16 15:00', 'America/Sao_Paulo')->utc(),
        'fim' => CarbonImmutable::parse('2026-09-16 15:30', 'America/Sao_Paulo')->utc(),
    ]);
    BloqueioAgenda::factory()->for($this->barbeiro)->create([
        'inicio' => CarbonImmutable::parse('2026-09-16 17:00', 'America/Sao_Paulo')->utc(),
        'fim' => CarbonImmutable::parse('2026-09-16 18:00', 'America/Sao_Paulo')->utc(),
    ]);

    expect(fn () => app(MarcarHorario::class)->handle(marcacao($this->barbeiro, $hora, [$this->corte, $this->barba])))
        ->toThrow(HorarioIndisponivel::class, $mensagem);
})->with([
    'antes da jornada' => ['08:30', 'Fora do horário de trabalho (09:00 às 19:00).'],
    'passa do fim' => ['18:30', 'Fora do horário de trabalho (09:00 às 19:00).'],
    'em cima de outro' => ['14:30', 'Já tem cliente marcado neste horário.'],
    'no bloqueio' => ['16:30', 'O barbeiro está com a agenda bloqueada neste horário.'],
]);

it('recusa dia em que o barbeiro não trabalha e libera a vaga de horário cancelado', function () {
    $domingo = new MarcarHorarioData((string) Str::uuid(), $this->barbeiro->id, null, CarbonImmutable::parse('2026-09-20 10:00', 'America/Sao_Paulo'), [$this->corte->id], null);
    expect(fn () => app(MarcarHorario::class)->handle($domingo))->toThrow(HorarioIndisponivel::class, 'O barbeiro não trabalha neste dia.');

    Agendamento::factory()->for($this->barbeiro)->cancelado()->create([
        'inicio' => CarbonImmutable::parse('2026-09-16 10:00', 'America/Sao_Paulo')->utc(),
        'fim' => CarbonImmutable::parse('2026-09-16 10:30', 'America/Sao_Paulo')->utc(),
    ]);
    expect(app(MarcarHorario::class)->handle(marcacao($this->barbeiro, '10:00', [$this->corte]))->status->value)->toBe('agendado');
});

it('cadastra o cliente novo junto com o horário, uma vez só no segundo envio', function () {
    $chave = (string) Str::uuid();
    $novo = new SalvarClienteData(nome: 'Rafa Mendes', telefone: null, observacao: null, aniversario: '09-22', anoNascimento: null);
    $dados = marcacao($this->barbeiro, '10:00', [$this->corte], $chave);
    $comNovo = new MarcarHorarioData($chave, $dados->profissionalId, null, $dados->inicio, $dados->servicoIds, null, clienteNovo: $novo);

    $horario = app(MarcarHorario::class)->handle($comNovo);
    app(MarcarHorario::class)->handle($comNovo);

    expect(Cliente::query()->count())->toBe(1)
        ->and($horario->refresh()->cliente?->nome)->toBe('Rafa Mendes')
        ->and($horario->cliente?->aniversario)->toBe('09-22');
});

it('não cadastra o cliente novo quando o horário é recusado', function () {
    Agendamento::factory()->for($this->barbeiro)->create([
        'inicio' => CarbonImmutable::parse('2026-09-16 10:00', 'America/Sao_Paulo')->utc(),
        'fim' => CarbonImmutable::parse('2026-09-16 10:30', 'America/Sao_Paulo')->utc(),
    ]);
    $antes = Cliente::query()->count();
    $dados = marcacao($this->barbeiro, '10:00', [$this->corte]);
    $comNovo = new MarcarHorarioData($dados->chaveIdempotencia, $dados->profissionalId, null, $dados->inicio, $dados->servicoIds, null, clienteNovo: new SalvarClienteData('Rafa', null, null));

    expect(fn () => app(MarcarHorario::class)->handle($comNovo))->toThrow(HorarioIndisponivel::class)
        ->and(Cliente::query()->count())->toBe($antes);
});

it('usa o cliente escolhido e ignora o cliente novo', function () {
    $cliente = Cliente::factory()->create();
    $dados = marcacao($this->barbeiro, '10:00', [$this->corte]);
    $escolhido = new MarcarHorarioData($dados->chaveIdempotencia, $dados->profissionalId, $cliente->id, $dados->inicio, $dados->servicoIds, null, clienteNovo: new SalvarClienteData('Outro', null, null));

    $horario = app(MarcarHorario::class)->handle($escolhido);

    expect($horario->cliente_id)->toBe($cliente->id)
        ->and(Cliente::query()->count())->toBe(1);
});
