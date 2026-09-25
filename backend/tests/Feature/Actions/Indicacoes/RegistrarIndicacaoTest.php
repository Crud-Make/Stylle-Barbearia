<?php

declare(strict_types=1);

use App\Actions\Indicacoes\RegistrarIndicacao;
use App\Data\Indicacoes\RegistrarIndicacaoData;
use App\Models\Cliente;
use App\Models\Indicacao;
use App\Models\User;
use Carbon\CarbonImmutable;

covers(RegistrarIndicacao::class);

it('registra a indicação com a data de hoje e não duplica no segundo envio com a mesma chave', function () {
    $this->travelTo(CarbonImmutable::parse('2026-09-25 22:30', 'America/Sao_Paulo'));
    $anderson = Cliente::factory()->create();
    $user = User::factory()->create();
    $dados = new RegistrarIndicacaoData(
        chaveIdempotencia: '0b7d7d1e-3f4c-4a55-9d0b-0f2a6e1c9a11',
        clienteId: $anderson->id,
        indicadoNome: 'Bruno Souza',
    );

    $primeira = app(RegistrarIndicacao::class)->handle($dados, $user);
    $segunda = app(RegistrarIndicacao::class)->handle($dados, $user);

    expect($segunda->id)->toBe($primeira->id)
        ->and(Indicacao::query()->count())->toBe(1)
        ->and($primeira->refresh())
        ->cliente_id->toBe($anderson->id)
        ->indicado_nome->toBe('Bruno Souza')
        ->data->toDateString()->toBe('2026-09-25')
        ->registrado_por->toBe($user->id);
});
