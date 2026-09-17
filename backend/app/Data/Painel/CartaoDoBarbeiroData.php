<?php

declare(strict_types=1);

namespace App\Data\Painel;

use Spatie\LaravelData\Data;

/**
 * O dia de um barbeiro e o progresso da meta dele. fotoUrl nula sem foto: o cartão mostra as iniciais.
 */
final class CartaoDoBarbeiroData extends Data
{
    public function __construct(
        public string $id,
        public string $nome,
        public int $atendimentosHoje,
        public int $faturamentoHojeCentavos,
        public int $produtosVendidosHoje,
        public ?ProgressoDaMetaData $progresso,
        public ?string $fotoUrl,
    ) {}
}
