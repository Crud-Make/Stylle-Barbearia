<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Tipo de saída de dinheiro: contas (internet, luz, água, aluguel), compra de produto ou insumo,
 * vale (adiantamento a um integrante da equipe) e outros.
 */
enum CategoriaDespesa: string
{
    case Contas = 'contas';
    case Produtos = 'produtos';
    case Vale = 'vale';
    case Outros = 'outros';
}
