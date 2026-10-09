<?php

declare(strict_types=1);

namespace App\Queries\Planos;

use App\Data\Planos\ClienteDoPlanoData;
use App\Data\Planos\LinhaDoPlanoData;
use App\Data\Planos\ServicoDoPlanoData;
use App\Data\Planos\UsoDoPlanoData;
use App\Models\Assinatura;
use App\Models\AssinaturaUso;
use App\Models\Plano;
use App\Models\Servico;
use App\Support\Hoje;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Aba Planos: cada cliente com plano dentro da validade (ou combo sem validade ainda com saldo), por
 * nome, com os quadradinhos dos atendimentos (o dia de cada vinda e quem atendeu) e os dias que
 * faltam para vencer.
 *
 * Uma consulta por relação (assinaturas, planos, serviços, clientes, vendedores, usos, atendimentos e
 * barbeiros). Índices usados: assinaturas_cliente_idx, assinatura_usos_assinatura_idx,
 * plano_servicos (pk).
 */
final class ClientesDoPlanoQuery
{
    /**
     * @return list<ClienteDoPlanoData>
     */
    public function handle(): array
    {
        $hoje = Hoje::data();

        return array_values(Assinatura::query()
            ->with([
                'plano.servicos:id,nome', 'cliente:id,nome', 'vendedor:id,nome',
                'usos' => fn ($usos) => $usos->orderBy('data'),
                'usos.atendimento:id,profissional_id', 'usos.atendimento.profissional:id,nome',
            ])
            ->where(fn (Builder $q) => $q->whereNull('fim')->orWhere('fim', '>=', $hoje->toDateString()))
            ->get()
            ->map(fn (Assinatura $a): ClienteDoPlanoData => $this->cliente($a, $hoje))
            // Combo sem validade e já usado por inteiro acabou: sai da aba.
            ->reject(fn (ClienteDoPlanoData $c): bool => $c->validoAte === null && $this->acabou($c))
            ->sortBy(fn (ClienteDoPlanoData $c): string => mb_strtolower($c->cliente))
            ->all());
    }

    private function cliente(Assinatura $assinatura, CarbonImmutable $hoje): ClienteDoPlanoData
    {
        $plano = $assinatura->plano ?? new Plano;
        $linhas = [$this->linhaDoCombo($assinatura, $plano)];

        return new ClienteDoPlanoData(
            id: $assinatura->id,
            clienteId: $assinatura->cliente_id,
            cliente: $assinatura->cliente->nome ?? '—',
            plano: $plano->nome ?? '—',
            mensal: $plano->ehMensal(),
            inicio: $assinatura->inicio->toDateString(),
            validoAte: $assinatura->fim?->toDateString(),
            diasRestantes: $assinatura->fim === null ? null : $this->diasAte($hoje, $assinatura->fim),
            vendedor: $assinatura->vendedor?->nome,
            linhas: array_map(fn (array $linha): LinhaDoPlanoData => $linha['linha'], $linhas),
            servicos: array_merge(...array_map(fn (array $linha): array => $linha['servicos'], $linhas)),
        );
    }

    /**
     * Uma fileira de atendimentos: cada vinda gasta 1, com só cabelo, só barba ou os dois.
     *
     * @return array{linha: LinhaDoPlanoData, servicos: list<ServicoDoPlanoData>}
     */
    private function linhaDoCombo(Assinatura $assinatura, Plano $plano): array
    {
        $servicos = $plano->servicos->sortBy('nome');

        return $this->linha('Atendimentos', $plano->quantidade_usos ?? 0, $assinatura->usos, $servicos);
    }

    /**
     * @param  Collection<int, AssinaturaUso>  $usos
     * @param  Collection<int, Servico>  $servicos
     * @return array{linha: LinhaDoPlanoData, servicos: list<ServicoDoPlanoData>}
     */
    private function linha(string $nome, int $total, Collection $usos, Collection $servicos): array
    {
        $restam = max(0, $total - $usos->count());

        return [
            'linha' => new LinhaDoPlanoData(
                servico: $nome,
                total: $total,
                usos: array_values($usos->map(fn (AssinaturaUso $uso): UsoDoPlanoData => new UsoDoPlanoData(
                    data: $uso->data->toDateString(),
                    barbeiro: $uso->atendimento?->profissional?->nome,
                ))->all()),
            ),
            'servicos' => array_values($servicos
                ->map(fn (Servico $servico): ServicoDoPlanoData => new ServicoDoPlanoData($servico->id, $servico->nome, $restam))
                ->all()),
        ];
    }

    /** Dias do calendário de hoje até o vencimento, os dois no fuso da barbearia (0 = vence hoje). */
    private function diasAte(CarbonImmutable $hoje, CarbonImmutable $fim): int
    {
        return (int) CarbonImmutable::parse($hoje->toDateString(), Hoje::FUSO)
            ->diffInDays(CarbonImmutable::parse($fim->toDateString(), Hoje::FUSO), false);
    }

    private function acabou(ClienteDoPlanoData $cliente): bool
    {
        return array_sum(array_map(fn (ServicoDoPlanoData $s): int => $s->restam, $cliente->servicos)) === 0;
    }
}
