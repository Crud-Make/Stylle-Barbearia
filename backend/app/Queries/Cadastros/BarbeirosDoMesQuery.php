<?php

declare(strict_types=1);

namespace App\Queries\Cadastros;

use App\Data\Cadastros\BarbeiroDoMesData;
use App\Data\Cadastros\NumerosDaAgendaData;
use App\Models\Atendimento;
use App\Models\Profissional;
use App\Support\Dinheiro;
use App\Support\Fotos;
use Carbon\CarbonImmutable;

/**
 * Os barbeiros no mês, de quem mais faturou para quem menos: cortes fechados no caixa, quantos
 * deles foram de cliente com cadastro e o faturado em serviços, somados numa consulta só, mais os números da agenda. Entra quem atende hoje e quem,
 * mesmo desativado depois, atendeu no mês.
 *
 * Índice usado: atendimentos (profissional_id, data).
 */
final class BarbeirosDoMesQuery
{
    public function __construct(private readonly NumerosDaAgendaQuery $agenda) {}

    /**
     * @return array<int, BarbeiroDoMesData>
     */
    public function handle(CarbonImmutable $mes): array
    {
        $somas = Atendimento::query()
            ->toBase()
            ->whereBetween('data', [$mes->startOfMonth()->toDateString(), $mes->endOfMonth()->toDateString()])
            ->groupBy('profissional_id')
            ->selectRaw('profissional_id, count(*) as cortes, count(cliente_id) as com_cadastro, sum(valor + valor_plano) as valor')
            ->get()
            ->keyBy('profissional_id');
        $agenda = $this->agenda->handle($mes);

        return Profissional::query()
            ->where(fn ($query) => $query->where(['ativo' => true, 'faz_atendimento' => true])->orWhereIn('id', $somas->keys()))
            ->orderBy('nome')
            ->get(['id', 'nome', 'foto_path'])
            ->map(function (Profissional $profissional) use ($somas, $agenda): BarbeiroDoMesData {
                $soma = $somas->get($profissional->id);
                $valor = $soma->valor ?? '0';

                return new BarbeiroDoMesData(
                    id: $profissional->id,
                    nome: $profissional->nome,
                    fotoUrl: Fotos::url($profissional->foto_path),
                    cortes: self::inteiro($soma->cortes ?? 0),
                    comCadastro: self::inteiro($soma->com_cadastro ?? 0),
                    faturadoCentavos: Dinheiro::centavos(is_string($valor) ? $valor : '0'),
                    agenda: $agenda[$profissional->id] ?? NumerosDaAgendaData::vazia(),
                );
            })
            ->sortByDesc(fn (BarbeiroDoMesData $barbeiro): int => $barbeiro->faturadoCentavos ?? 0)
            ->values()
            ->all();
    }

    private static function inteiro(mixed $valor): int
    {
        return is_numeric($valor) ? (int) $valor : 0;
    }
}
