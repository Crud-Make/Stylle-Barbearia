<?php

declare(strict_types=1);

namespace App\Data\Caixa;

use App\Enums\FormaPagamento;

/**
 * Entrada de RegistrarAtendimento, já validada: valores em decimal ("30.00") e os serviços na
 * ordem em que foram escolhidos. clienteNovo é o nome digitado de quem ainda não tem cadastro, e
 * clienteNovoTelefone o WhatsApp dele em E.164, se veio. infantil marca corte de criança.
 * data é o dia do caixa ("2026-09-17"); sem ela, hoje. assinaturaId é o combo usado; com ele, a
 * forma de pagamento só vale para o que sobrar a pagar (extras).
 */
final readonly class RegistrarAtendimentoData
{
    /**
     * @param  list<string>  $servicoIds
     */
    public function __construct(
        public string $chaveIdempotencia,
        public string $profissionalId,
        public array $servicoIds,
        public string $valor,
        public ?FormaPagamento $formaPagamento,
        public string $caixinha,
        public ?string $clienteId,
        public ?string $observacao,
        public ?string $estiloDeCorteId = null,
        public ?string $clienteNovo = null,
        public ?string $data = null,
        public ?string $assinaturaId = null,
        public ?string $clienteNovoTelefone = null,
        public bool $infantil = false,
    ) {}
}
