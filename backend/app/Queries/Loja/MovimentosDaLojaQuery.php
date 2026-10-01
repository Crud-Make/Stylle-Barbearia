<?php

declare(strict_types=1);

namespace App\Queries\Loja;

use App\Data\Loja\MovimentoDaLojaData;
use App\Models\MovimentoLoja;
use App\Support\Hoje;

/**
 * As últimas movimentações do estoque da loja (entradas, saídas e vendas), mais recentes primeiro.
 *
 * Índice usado: movimentos_loja_criado_em_idx.
 */
final class MovimentosDaLojaQuery
{
    private const int LIMITE = 15;

    /**
     * @return list<MovimentoDaLojaData>
     */
    public function handle(): array
    {
        return array_values(MovimentoLoja::recentes(self::LIMITE)->get()
            ->map(fn (MovimentoLoja $m): MovimentoDaLojaData => self::paraData($m))
            ->all());
    }

    /** O movimento como a tela o mostra; espera produto e registradoPor carregados. */
    public static function paraData(MovimentoLoja $m): MovimentoDaLojaData
    {
        return new MovimentoDaLojaData(
            id: $m->id,
            quando: $m->criado_em?->setTimezone(Hoje::FUSO)->format('d/m H:i') ?? '',
            produto: $m->produto->nome ?? '—',
            tipo: $m->tipo,
            quantidade: $m->quantidade,
            motivo: $m->motivo,
            registradoPor: $m->registradoPor?->name,
        );
    }
}
