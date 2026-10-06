<?php

declare(strict_types=1);

namespace App\Data\MeuPainel;

use App\Enums\FormaPagamento;
use Spatie\LaravelData\Data;

/**
 * Um atendimento do barbeiro na lista do Meu painel. Cliente null é atendimento sem cadastro;
 * forma de pagamento null é corte do plano (combo).
 */
final class MeuAtendimentoData extends Data
{
    /**
     * @param  list<string>  $servicos
     */
    public function __construct(
        public string $id,
        public string $data,
        public ?string $hora,
        public ?string $cliente,
        public array $servicos,
        public int $valorCentavos,
        public ?FormaPagamento $formaPagamento,
        public int $caixinhaCentavos,
        public bool $infantil,
    ) {}
}
