<?php

declare(strict_types=1);

namespace App\Queries\MeuPainel;

use App\Data\MeuPainel\BarbeiroDoMeuPainelData;
use App\Data\MeuPainel\MeuPainelData;
use App\Data\Painel\CartaoDoBarbeiroData;
use App\Data\Painel\FiltroDoPainelData;
use App\Enums\JanelaDoPainel;
use App\Models\Profissional;
use App\Queries\Painel\ResumoDoDiaQuery;
use App\Support\Fotos;
use App\Support\Hoje;
use App\Support\JanelaDoMeuPainel;
use Carbon\CarbonImmutable;

/**
 * Monta o Meu painel de um profissional no período escolhido. A meta vem do mesmo resumo do Painel
 * (mesma barra, mesmas contas); o ganho, do Acerto do Financeiro.
 */
final class MeuPainelQuery
{
    public function __construct(
        private readonly ProducaoDoBarbeiroQuery $producao,
        private readonly AtendimentosDoBarbeiroQuery $atendimentos,
        private readonly GanhoDoMesDoBarbeiroQuery $ganho,
        private readonly FaixaDeComissaoQuery $faixa,
        private readonly AgendaDeHojeDoBarbeiroQuery $agenda,
        private readonly ResumoDoDiaQuery $resumo,
    ) {}

    public function handle(Profissional $profissional, JanelaDoPainel $janela, CarbonImmutable $data): MeuPainelData
    {
        $periodo = JanelaDoMeuPainel::de($janela->value, $data, Hoje::data());
        $cartao = collect($this->resumo->handle(new FiltroDoPainelData($data, $profissional->id))->barbeiros)
            ->first(fn (CartaoDoBarbeiroData $cartao): bool => $cartao->id === $profissional->id);

        return new MeuPainelData(
            barbeiro: new BarbeiroDoMeuPainelData($profissional->id, $profissional->nome, Fotos::url($profissional->foto_path)),
            producao: $this->producao->handle($profissional->id, $periodo->inicio, $periodo->fim),
            anterior: $this->producao->handle($profissional->id, $periodo->anteriorInicio, $periodo->anteriorFim),
            ganho: $this->ganho->handle($profissional->id, $data),
            faixa: $this->faixa->handle($profissional->id, $data),
            meta: $cartao?->progresso,
            atendimentos: $this->atendimentos->handle($profissional->id, $periodo->inicio, $periodo->fim),
            agendaDeHoje: $this->agenda->handle($profissional->id),
        );
    }
}
