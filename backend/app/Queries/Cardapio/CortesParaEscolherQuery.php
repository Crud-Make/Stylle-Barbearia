<?php

declare(strict_types=1);

namespace App\Queries\Cardapio;

use App\Data\Cardapio\OpcaoDeCorteData;
use App\Models\EstiloDeCorte;
use App\Support\Fotos;

/**
 * Cortes da vitrine (ativos) para escolher ao marcar horário ou lançar atendimento. Uma consulta,
 * sem gravar nada.
 *
 * Índices usados: estilos_de_corte_vitrine_idx (ativo, categoria, nome).
 */
final class CortesParaEscolherQuery
{
    /**
     * @return array<int, OpcaoDeCorteData>
     */
    public function handle(): array
    {
        return EstiloDeCorte::query()
            ->where('ativo', true)
            ->orderBy('categoria')
            ->orderBy('nome')
            ->get(['id', 'nome', 'servico_id', 'foto_path'])
            ->map(fn (EstiloDeCorte $estilo): OpcaoDeCorteData => new OpcaoDeCorteData($estilo->id, $estilo->nome, $estilo->servico_id, Fotos::url($estilo->foto_path)))
            ->all();
    }
}
