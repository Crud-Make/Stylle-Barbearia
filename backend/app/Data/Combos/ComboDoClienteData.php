<?php

declare(strict_types=1);

namespace App\Data\Combos;

use App\Data\Planos\SaldoDoServicoData;
use Spatie\LaravelData\Data;

/**
 * Combo ativo de um cliente, como o lançamento de atendimento o usa: quanto resta, quais serviços
 * ele cobre e se a sobrancelha grátis ainda está disponível. No plano mensal, servicoIds são só os
 * serviços com saldo, todos saem pelo plano, e saldos traz o de cada um. Cada uso vale
 * valorPorUsoCentavos (valor pago ÷ usos), que é o preço do serviço no atendimento.
 */
final class ComboDoClienteData extends Data
{
    /**
     * @param  list<string>  $servicoIds
     * @param  list<SaldoDoServicoData>  $saldos
     */
    public function __construct(
        public string $assinaturaId,
        public string $plano,
        public int $restam,
        public int $total,
        public array $servicoIds,
        public bool $sobrancelhaDisponivel,
        public bool $mensal = false,
        public array $saldos = [],
        public int $valorPorUsoCentavos = 0,
    ) {}
}
