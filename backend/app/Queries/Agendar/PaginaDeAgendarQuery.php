<?php

declare(strict_types=1);

namespace App\Queries\Agendar;

use App\Data\Agenda\ServicoParaMarcarData;
use App\Data\Agendar\BarbeiroParaAgendarData;
use App\Data\Agendar\PaginaDeAgendarData;
use App\Models\HorarioTrabalho;
use App\Models\Profissional;
use App\Models\Servico;
use App\Support\Dinheiro;
use App\Support\JanelaDoLink;
use Carbon\CarbonImmutable;

/**
 * Página pública de agendamento: barbeiros ativos com os dias que trabalham, serviços ativos e os
 * dias abertos no link. Duas consultas (mais o eager loading das jornadas), sem gravar nada.
 */
final class PaginaDeAgendarQuery
{
    public function handle(): PaginaDeAgendarData
    {
        return new PaginaDeAgendarData(
            barbeiros: $this->barbeiros(),
            servicos: $this->servicos(),
            dias: array_map(fn (CarbonImmutable $dia): string => $dia->toDateString(), JanelaDoLink::dias()),
            pagarNoLink: config()->boolean('pagamentos.no_link'),
        );
    }

    /**
     * @return array<int, BarbeiroParaAgendarData>
     */
    private function barbeiros(): array
    {
        return Profissional::query()
            ->where('ativo', true)
            ->where('faz_atendimento', true)
            ->with('horariosTrabalho:id,profissional_id,dia_semana')
            ->orderBy('nome')
            ->get(['id', 'nome'])
            ->map(fn (Profissional $barbeiro): BarbeiroParaAgendarData => new BarbeiroParaAgendarData(
                id: $barbeiro->id,
                nome: $barbeiro->nome,
                diasDaSemana: $barbeiro->horariosTrabalho->map(fn (HorarioTrabalho $jornada): int => $jornada->dia_semana)->sort()->values()->all(),
            ))
            ->all();
    }

    /**
     * @return array<int, ServicoParaMarcarData>
     */
    private function servicos(): array
    {
        return Servico::query()
            ->where('ativo', true)
            ->orderBy('categoria')
            ->orderBy('nome')
            ->get()
            ->map(fn (Servico $servico): ServicoParaMarcarData => new ServicoParaMarcarData(
                id: $servico->id,
                nome: $servico->nome,
                categoria: $servico->categoria,
                duracaoMin: $servico->duracao_min,
                precoCentavos: Dinheiro::centavos($servico->preco),
            ))
            ->all();
    }
}
