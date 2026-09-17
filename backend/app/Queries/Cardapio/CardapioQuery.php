<?php

declare(strict_types=1);

namespace App\Queries\Cardapio;

use App\Data\Cardapio\CardapioData;
use App\Data\Cardapio\EstiloDeCorteData;
use App\Data\Cardapio\OpcaoDeServicoDoCardapioData;
use App\Models\EstiloDeCorte;
use App\Models\Servico;
use App\Support\Dinheiro;
use App\Support\Fotos;

/**
 * Vitrine do cardápio de cortes: estilos com o serviço junto (eager loading) e, para o formulário
 * do dono, os serviços ativos. Duas consultas mais o eager loading, sem gravar nada.
 *
 * Índices usados: estilos_de_corte_vitrine_idx (ativo, categoria, nome).
 */
final class CardapioQuery
{
    public function handle(bool $comInativos): CardapioData
    {
        return new CardapioData(
            estilos: EstiloDeCorte::paraVitrine($comInativos)->get()
                ->map(fn (EstiloDeCorte $estilo): EstiloDeCorteData => new EstiloDeCorteData(
                    id: $estilo->id,
                    nome: $estilo->nome,
                    descricao: $estilo->descricao,
                    categoria: $estilo->categoria,
                    servicoId: $estilo->servico_id,
                    servico: $estilo->servico->nome,
                    precoCentavos: Dinheiro::centavos($estilo->servico->preco),
                    duracaoMin: $estilo->servico->duracao_min,
                    fotoUrl: Fotos::url($estilo->foto_path),
                    ativo: $estilo->ativo,
                ))
                ->all(),
            servicos: Servico::query()
                ->where('ativo', true)
                ->orderBy('nome')
                ->get(['id', 'nome'])
                ->map(fn (Servico $servico): OpcaoDeServicoDoCardapioData => new OpcaoDeServicoDoCardapioData($servico->id, $servico->nome))
                ->all(),
        );
    }
}
