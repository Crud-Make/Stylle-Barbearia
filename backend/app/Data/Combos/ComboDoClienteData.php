<?php

declare(strict_types=1);

namespace App\Data\Combos;

use Spatie\LaravelData\Data;

/**
 * Combo ativo de um cliente, como o lançamento de atendimento o usa: quanto resta, quais serviços
 * ele cobre e se a sobrancelha grátis ainda está disponível.
 */
final class ComboDoClienteData extends Data
{
    /**
     * @param  list<string>  $servicoIds
     */
    public function __construct(
        public string $assinaturaId,
        public string $plano,
        public int $restam,
        public int $total,
        public array $servicoIds,
        public bool $sobrancelhaDisponivel,
    ) {}
}
