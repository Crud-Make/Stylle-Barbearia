<?php

declare(strict_types=1);

use App\Actions\Planos\ExcluirPlano;
use App\Enums\Papel;
use App\Http\Controllers\Planos\PlanoController;
use App\Http\Requests\Planos\ExcluirPlanoRequest;
use App\Models\Assinatura;
use App\Models\Atendimento;
use App\Models\Caixa;
use App\Policies\AssinaturaPolicy;
use Carbon\CarbonImmutable;
use Illuminate\Validation\ValidationException;

covers(ExcluirPlano::class, ExcluirPlanoRequest::class, PlanoController::class, AssinaturaPolicy::class);

beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2026-10-08 10:00:00', 'America/Sao_Paulo'));
    $this->caixa = Caixa::factory()->create(['data' => '2026-10-08']);
    $this->plano = Assinatura::factory()->create(['inicio' => '2026-10-08', 'fim' => '2026-11-07']);
});

/** Uma vinda do plano lançada no caixa do dia. */
function vindaDoPlano(Assinatura $plano, string $dia): Atendimento
{
    $atendimento = Atendimento::factory()->doPlano()->create(['data' => $dia, 'cliente_id' => $plano->cliente_id]);
    $plano->usos()->create(['data' => $dia, 'atendimento_id' => $atendimento->id]);

    return $atendimento;
}

it('exclui o plano com as vindas e os atendimentos delas, com os caixas abertos', function () {
    $vinda = vindaDoPlano($this->plano, '2026-10-08');
    $outro = Atendimento::factory()->create(['data' => '2026-10-08']);
    $nome = $this->plano->cliente->nome ?? '';

    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->delete(route('planos.destroy', $this->plano))
        ->assertRedirect(route('planos.index'))
        ->assertInertiaFlash('toast.message', "Plano de {$nome} excluído.");

    expect(Assinatura::query()->count())->toBe(0)
        ->and(Atendimento::query()->pluck('id')->all())->toBe([$outro->id])
        ->and(Atendimento::query()->find($vinda->id))->toBeNull();

    // De novo, sem nada para excluir: não faz nada.
    app(ExcluirPlano::class)->handle($this->plano);
});

it('recusa com venda ou vinda num caixa já fechado', function () {
    vindaDoPlano($this->plano, '2026-10-08');
    $this->caixa->update(['fechado_em' => now(), 'fechado_por' => $this->caixa->aberto_por, 'valor_contado' => '100.00']);

    expect(fn () => app(ExcluirPlano::class)->handle($this->plano))
        ->toThrow(ValidationException::class, 'Esse plano tem venda ou vinda num caixa já fechado: não dá para excluir.');
    expect(Assinatura::query()->count())->toBe(1)->and(Atendimento::query()->count())->toBe(1);

    $semCaixa = Assinatura::factory()->create(['inicio' => '2026-09-01']);
    expect(fn () => app(ExcluirPlano::class)->handle($semCaixa))->toThrow(ValidationException::class);
});

it('barbeiro não exclui plano', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))->delete(route('planos.destroy', $this->plano))->assertForbidden();
    expect(Assinatura::query()->count())->toBe(1);
});
