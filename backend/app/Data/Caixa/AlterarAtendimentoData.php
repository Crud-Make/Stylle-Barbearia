<?php

declare(strict_types=1);

namespace App\Data\Caixa;

use App\Enums\FormaPagamento;

/**
 * Entrada de AlterarAtendimento, já validada: o lançamento inteiro como ficou depois da canetinha.
 * Valores em decimal ("30.00"); clienteNovo é o nome digitado de quem ainda não tem cadastro, e
 * clienteNovoTelefone o WhatsApp dele em E.164, se veio. infantil marca corte de criança.
 */
final readonly class AlterarAtendimentoData
{
    /**
     * @param  list<string>  $servicoIds
     */
    public function __construct(
        public string $profissionalId,
        public array $servicoIds,
        public string $valor,
        public FormaPagamento $formaPagamento,
        public string $caixinha,
        public ?string $clienteId,
        public ?string $clienteNovo,
        public ?string $observacao,
        public ?string $clienteNovoTelefone = null,
        public bool $infantil = false,
    ) {}
}
