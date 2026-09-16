<?php

declare(strict_types=1);

namespace App\Data\Caixa;

use App\Enums\CategoriaDespesa;
use App\Enums\FormaPagamento;

/**
 * Entrada de RegistrarSaida, já validada: valor em decimal ("89.90") e, no vale, quem recebeu.
 */
final readonly class RegistrarSaidaData
{
    public function __construct(
        public string $chaveIdempotencia,
        public string $descricao,
        public string $valor,
        public CategoriaDespesa $categoria,
        public FormaPagamento $formaPagamento,
        public ?string $profissionalId,
        public bool $descontarDaComissao,
    ) {}
}
