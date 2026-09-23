<?php

declare(strict_types=1);

namespace App\Data\Caixa;

use Spatie\LaravelData\Data;

/**
 * Um atendimento lançado hoje, como aparece na lista do caixa, com o que a canetinha precisa para
 * abrir o formulário preenchido, quem o alterou por último, se usou combo (aí não se altera) e se
 * foi corte infantil.
 * Valores em centavos.
 */
final class AtendimentoDoCaixaData extends Data
{
    public function __construct(
        public string $id,
        public ?string $hora,
        public string $barbeiro,
        public string $servicos,
        public ?string $corte,
        public string $cliente,
        public ?string $formaPagamento,
        public int $valorCentavos,
        public int $caixinhaCentavos,
        public string $profissionalId = '',
        /** @var list<string> */
        public array $servicoIds = [],
        public ?string $clienteId = null,
        public ?string $observacao = null,
        public ?string $alteradoPor = null,
        public ?string $alteradoEm = null,
        public bool $doCombo = false,
        public bool $infantil = false,
    ) {}
}
