<?php

declare(strict_types=1);

use App\Actions\Agendar\AgendarPeloLink;
use App\Data\Agendar\AgendarPeloLinkData;
use App\Enums\OrigemAgendamento;
use App\Enums\StatusAgendamento;
use App\Enums\StatusPagamento;
use App\Exceptions\HorarioIndisponivel;
use App\Models\Agendamento;
use App\Models\Cliente;
use App\Models\HorarioTrabalho;
use App\Models\Profissional;
use App\Models\Servico;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;

covers(AgendarPeloLink::class);

function pedidoPeloLink(Profissional $barbeiro, Servico $servico, string $quando, string $telefone = '+5561999998888', ?string $chave = null): AgendarPeloLinkData
{
    return new AgendarPeloLinkData(
        chaveIdempotencia: $chave ?? (string) Str::uuid(),
        nome: 'Rikelme',
        telefone: $telefone,
        profissionalId: $barbeiro->id,
        inicio: CarbonImmutable::parse($quando, 'America/Sao_Paulo'),
        servicoIds: [$servico->id],
    );
}

beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2026-09-16 10:00', 'America/Sao_Paulo'));
    $this->barbeiro = Profissional::factory()->create();
    HorarioTrabalho::factory()->for($this->barbeiro)->create(['dia_semana' => 4]);
    $this->corte = Servico::factory()->create(['duracao_min' => 30]);
});

it('cadastra o cliente novo pelo telefone e marca como vindo do link', function () {
    $agendamento = app(AgendarPeloLink::class)->handle(pedidoPeloLink($this->barbeiro, $this->corte, '2026-09-17 10:00'));

    expect($agendamento->origem)->toBe(OrigemAgendamento::Link)
        ->and($agendamento->cliente?->nome)->toBe('Rikelme')
        ->and($agendamento->cliente?->telefone)->toBe('+5561999998888');
});

it('usa o cliente que já tem o telefone sem trocar o nome e não duplica no segundo envio', function () {
    $cliente = Cliente::factory()->create(['nome' => 'Rikelme Souza', 'telefone' => '+5561999998888']);
    $chave = (string) Str::uuid();

    $primeiro = app(AgendarPeloLink::class)->handle(pedidoPeloLink($this->barbeiro, $this->corte, '2026-09-17 10:00', chave: $chave));
    $segundo = app(AgendarPeloLink::class)->handle(pedidoPeloLink($this->barbeiro, $this->corte, '2026-09-17 10:00', chave: $chave));

    expect($primeiro->cliente_id)->toBe($cliente->id)
        ->and($segundo->id)->toBe($primeiro->id)
        ->and($cliente->fresh()?->nome)->toBe('Rikelme Souza')
        ->and(Cliente::query()->count())->toBe(1)
        ->and(Agendamento::query()->count())->toBe(1);
});

it('recusa fora da janela do link', function (string $quando) {
    expect(fn () => app(AgendarPeloLink::class)->handle(pedidoPeloLink($this->barbeiro, $this->corte, $quando)))
        ->toThrow(HorarioIndisponivel::class, 'Pelo link dá para marcar a partir de 1 hora antes e até 14 dias à frente.');
})->with([
    'em menos de 1 hora' => ['2026-09-16 10:30'],
    'depois de 14 dias' => ['2026-10-01 10:00'],
]);

it('não deixa o cliente novo cadastrado quando o horário está ocupado', function () {
    Agendamento::factory()->for($this->barbeiro)->create([
        'inicio' => CarbonImmutable::parse('2026-09-17 10:00', 'America/Sao_Paulo')->utc(),
        'fim' => CarbonImmutable::parse('2026-09-17 10:30', 'America/Sao_Paulo')->utc(),
    ]);
    $clientesAntes = Cliente::query()->count();

    expect(fn () => app(AgendarPeloLink::class)->handle(pedidoPeloLink($this->barbeiro, $this->corte, '2026-09-17 10:00', '+5561988887777')))
        ->toThrow(HorarioIndisponivel::class, 'Já tem cliente marcado neste horário.');
    expect(Cliente::query()->count())->toBe($clientesAntes);
});

it('com o pagamento no link, guarda o horário por 15 minutos e abre o Pix do total', function () {
    config(['pagamentos.no_link' => true]);
    $this->corte->update(['preco' => '30.00']);

    $agendamento = app(AgendarPeloLink::class)->handle(pedidoPeloLink($this->barbeiro, $this->corte, '2026-09-17 10:00'));

    expect($agendamento->status)->toBe(StatusAgendamento::AguardandoPagamento)
        ->and($agendamento->reservado_ate?->equalTo(now()->addMinutes(15)))->toBeTrue()
        ->and($agendamento->pagamento?->status)->toBe(StatusPagamento::Pendente)
        ->and($agendamento->pagamento?->valor)->toBe('30.00');
});

it('não deixa outro cliente pegar o horário guardado, só depois que a reserva vence', function () {
    config(['pagamentos.no_link' => true]);
    app(AgendarPeloLink::class)->handle(pedidoPeloLink($this->barbeiro, $this->corte, '2026-09-17 10:00'));

    expect(fn () => app(AgendarPeloLink::class)->handle(pedidoPeloLink($this->barbeiro, $this->corte, '2026-09-17 10:00', '+5561988887777')))
        ->toThrow(HorarioIndisponivel::class, 'Já tem cliente marcado neste horário.');

    $this->travel(16)->minutes();
    $segundo = app(AgendarPeloLink::class)->handle(pedidoPeloLink($this->barbeiro, $this->corte, '2026-09-17 10:00', '+5561988887777'));

    expect($segundo->status)->toBe(StatusAgendamento::AguardandoPagamento)
        ->and(Agendamento::query()->where('status', StatusAgendamento::Cancelado)->count())->toBe(1);
});

it('sem o pagamento no link, marca direto como antes', function () {
    $agendamento = app(AgendarPeloLink::class)->handle(pedidoPeloLink($this->barbeiro, $this->corte, '2026-09-17 10:00'));

    expect($agendamento->status)->toBe(StatusAgendamento::Agendado)
        ->and($agendamento->pagamento)->toBeNull();
});
