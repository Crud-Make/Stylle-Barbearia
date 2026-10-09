<?php

declare(strict_types=1);

namespace App\Actions\Combos;

use App\Models\Assinatura;
use App\Models\AssinaturaUso;
use App\Models\Atendimento;
use App\Models\Plano;
use App\Models\Servico;
use App\Support\Dinheiro;
use Illuminate\Validation\ValidationException;

/**
 * Usa o plano (ou combo) do cliente num atendimento: cada atendimento gasta 1 do plano, faça ele só
 * cabelo, só barba ou os dois (docs/negocio.md, 08/10). O atendimento vale o que o cliente pagou ÷
 * os atendimentos do plano (Plano Master R$ 200 ÷ 4 = R$ 50), dividido entre os serviços do plano
 * feitos nele; esse é o preço deles no atendimento, pago pelo plano. O que o plano não cobre é cobrado.
 * Combo do Clube: a sobrancelha, se ainda não usada nele, sai de graça (R$ 0).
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

        $usados = $this->usar($assinatura, $plano, $atendimento, $servicoIds);
        $precos = $this->dividir($assinatura->valorPorAtendimento($plano->quantidade_usos), $usados);
        $sobrancelha = $plano->ehMensal() ? null : $this->sobrancelha($assinatura, $atendimento, $servicoIds);

        return $sobrancelha === null ? $precos : [...$precos, $sobrancelha => '0.00'];
    }

    /**
     * Os serviços do atendimento que o plano cobre; gasta 1 atendimento do plano.
     *
     * @param  list<string>  $servicoIds
     * @return list<string>
     */
    private function usar(Assinatura $assinatura, Plano $plano, Atendimento $atendimento, array $servicoIds): array
    {
        $cobertos = $plano->servicos->map(fn (Servico $servico): string => $servico->id)->all();
        $usados = array_values(array_filter($servicoIds, fn (string $id): bool => in_array($id, $cobertos, true)));

        if ($usados === []) {
            throw ValidationException::withMessages(['servicos' => "O {$plano->nome} cobre só {$plano->servicos->pluck('nome')->sort()->implode(' e ')}."]);
        }

        AssinaturaUso::query()->create(['assinatura_id' => $assinatura->id, 'data' => $atendimento->data, 'atendimento_id' => $atendimento->id]);

        return $usados;
    }

    /**
     * O valor do atendimento dividido entre os serviços do plano feitos nele; os centavos que sobram
     * ficam no primeiro.
     *
     * @param  list<string>  $servicos
     * @return array<string, string>
     */
    private function dividir(string $valor, array $servicos): array
    {
        $total = Dinheiro::centavos($valor);
        $parte = intdiv($total, count($servicos));
        $precos = [];

        foreach ($servicos as $i => $id) {
            $precos[$id] = Dinheiro::decimal($parte + ($i === 0 ? $total - $parte * count($servicos) : 0));
        }

        return $precos;
    }

    private function conferir(Assinatura $assinatura, Plano $plano, Atendimento $atendimento): void
    {
        $usados = $assinatura->usos()->count();
        $vencido = $assinatura->fim !== null && $assinatura->fim->toDateString() < $atendimento->data->toDateString();

        if ($assinatura->cliente_id !== $atendimento->cliente_id || $vencido || $usados >= $plano->quantidade_usos) {
            throw ValidationException::withMessages(['assinatura_id' => 'Esse plano não está disponível para este cliente (vencido ou sem atendimentos).']);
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
