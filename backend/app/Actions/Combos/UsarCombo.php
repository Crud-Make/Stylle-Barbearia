<?php

declare(strict_types=1);

namespace App\Actions\Combos;

use App\Data\Planos\SaldoDoServicoData;
use App\Models\Assinatura;
use App\Models\AssinaturaUso;
use App\Models\Atendimento;
use App\Models\Plano;
use App\Models\Servico;
use Illuminate\Validation\ValidationException;

/**
 * Usa o combo (ou plano) do cliente num atendimento. Cada uso vale a parte dele no plano (valor pago ÷
 * usos, docs/negocio.md 05/10): esse é o preço do serviço no atendimento, pago pelo plano.
 *
 * Combo: o primeiro serviço escolhido que o combo cobre gasta um uso; a sobrancelha, se ainda não
 * usada neste combo, sai de graça (R$ 0). Plano mensal: cada serviço escolhido com saldo gasta 1 do
 * saldo daquele serviço; o que não tem saldo é cobrado. Sem as vantagens do Clube.
 *
 * Recusa plano de outro cliente, vencido, sem saldo ou atendimento sem serviço do plano. Roda dentro
 * da transação do lançamento, com a assinatura travada.
 */
final class UsarCombo
{
    /** Nome do serviço da sobrancelha grátis do Clube de Vantagens. */
    private const string SOBRANCELHA = 'sobrancelha';

    /**
     * @param  list<string>  $servicoIds
     * @return array<string, string> serviço => preço pago pelo plano (a sobrancelha grátis, '0.00')
     */
    public function handle(Atendimento $atendimento, string $assinaturaId, array $servicoIds): array
    {
        $assinatura = Assinatura::query()->lockForUpdate()->findOrFail($assinaturaId);
        $plano = Plano::query()->with('servicos:id,nome')->findOrFail($assinatura->plano_id);
        $this->conferir($assinatura, $plano, $atendimento);

        $usados = $plano->ehMensal()
            ? $this->usarMensal($assinatura, $plano, $atendimento, $servicoIds)
            : $this->usarCombo($assinatura, $plano, $atendimento, $servicoIds);
        $precos = array_fill_keys($usados, $plano->valorPorUso($assinatura->valor_pago));
        $sobrancelha = $plano->ehMensal() ? null : $this->sobrancelha($assinatura, $atendimento, $servicoIds);

        return $sobrancelha === null ? $precos : [...$precos, $sobrancelha => '0.00'];
    }

    /**
     * @param  list<string>  $servicoIds
     * @return list<string>
     */
    private function usarCombo(Assinatura $assinatura, Plano $plano, Atendimento $atendimento, array $servicoIds): array
    {
        $cobertos = $plano->servicos->map(fn (Servico $servico): string => $servico->id)->all();
        $coberto = collect($servicoIds)->first(fn (string $id): bool => in_array($id, $cobertos, true))
            ?? throw ValidationException::withMessages(['servicos' => "O {$plano->nome} cobre só {$plano->servicos->pluck('nome')->sort()->implode(' ou ')}."]);

        AssinaturaUso::query()->create(['assinatura_id' => $assinatura->id, 'data' => $atendimento->data, 'atendimento_id' => $atendimento->id]);

        return [$coberto];
    }

    /**
     * @param  list<string>  $servicoIds
     * @return list<string>
     */
    private function usarMensal(Assinatura $assinatura, Plano $plano, Atendimento $atendimento, array $servicoIds): array
    {
        $saldos = collect(Assinatura::saldosPorServico([$assinatura->id])[$assinatura->id] ?? [])
            ->keyBy(fn (SaldoDoServicoData $saldo): string => (string) $saldo->servicoId);
        $usados = array_values(array_filter($servicoIds, fn (string $id): bool => ($saldos->get($id)->restam ?? 0) > 0));

        if ($usados === []) {
            throw ValidationException::withMessages(['servicos' => $this->semSaldo($plano, $saldos->all(), $servicoIds)]);
        }

        foreach ($usados as $id) {
            AssinaturaUso::query()->create(['assinatura_id' => $assinatura->id, 'data' => $atendimento->data, 'atendimento_id' => $atendimento->id, 'servico_id' => $id]);
        }

        return $usados;
    }

    /**
     * @param  array<string, SaldoDoServicoData>  $saldos
     * @param  list<string>  $servicoIds
     */
    private function semSaldo(Plano $plano, array $saldos, array $servicoIds): string
    {
        $esgotado = collect($servicoIds)->first(fn (string $id): bool => isset($saldos[$id]));

        return $esgotado === null
            ? "O {$plano->nome} cobre só ".collect($saldos)->pluck('servico')->implode(' e ').'.'
            : "O {$plano->nome} não tem mais saldo de {$saldos[$esgotado]->servico}.";
    }

    private function conferir(Assinatura $assinatura, Plano $plano, Atendimento $atendimento): void
    {
        $usados = $assinatura->usos()->count();
        $vencido = $assinatura->fim !== null && $assinatura->fim->toDateString() < $atendimento->data->toDateString();

        if ($assinatura->cliente_id !== $atendimento->cliente_id || $vencido || $usados >= $plano->quantidade_usos) {
            throw ValidationException::withMessages(['assinatura_id' => 'Esse combo não está disponível para este cliente.']);
        }
    }

    /**
     * @param  list<string>  $servicoIds
     */
    private function sobrancelha(Assinatura $assinatura, Atendimento $atendimento, array $servicoIds): ?string
    {
        if ($assinatura->sobrancelha_atendimento_id !== null) {
            return null;
        }

        $id = Servico::query()->whereKey($servicoIds)->whereRaw('lower(nome) = ?', [self::SOBRANCELHA])->value('id');

        if (! is_string($id)) {
            return null;
        }

        $assinatura->update(['sobrancelha_atendimento_id' => $atendimento->id]);

        return $id;
    }
}
