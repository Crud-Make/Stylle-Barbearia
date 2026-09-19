<?php

declare(strict_types=1);

namespace App\Actions\Combos;

use App\Models\Assinatura;
use App\Models\AssinaturaUso;
use App\Models\Atendimento;
use App\Models\Plano;
use App\Models\Servico;
use Illuminate\Validation\ValidationException;

/**
 * Usa o combo do cliente num atendimento: o primeiro serviço escolhido que o combo cobre sai de
 * graça e gasta um uso; a sobrancelha, se ainda não usada neste combo, também sai de graça. Recusa
 * combo de outro cliente, vencido, sem saldo ou atendimento sem o serviço do combo.
 *
 * Roda dentro da transação do lançamento, com a assinatura travada.
 */
final class UsarCombo
{
    /** Nome do serviço da sobrancelha grátis do Clube de Vantagens. */
    private const string SOBRANCELHA = 'sobrancelha';

    /**
     * @param  list<string>  $servicoIds
     * @return list<string> serviços que saíram de graça
     */
    public function handle(Atendimento $atendimento, string $assinaturaId, array $servicoIds): array
    {
        $assinatura = Assinatura::query()->lockForUpdate()->findOrFail($assinaturaId);
        $plano = Plano::query()->with('servicos:id,nome')->findOrFail($assinatura->plano_id);
        $this->conferir($assinatura, $plano, $atendimento);

        $cobertos = $plano->servicos->map(fn (Servico $servico): string => $servico->id)->all();
        $coberto = collect($servicoIds)->first(fn (string $id): bool => in_array($id, $cobertos, true))
            ?? throw ValidationException::withMessages(['servicos' => "O {$plano->nome} cobre só {$plano->servicos->pluck('nome')->sort()->implode(' ou ')}."]);

        AssinaturaUso::query()->create(['assinatura_id' => $assinatura->id, 'data' => $atendimento->data, 'atendimento_id' => $atendimento->id]);

        return array_values(array_filter([$coberto, $this->sobrancelha($assinatura, $atendimento, $servicoIds)]));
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
