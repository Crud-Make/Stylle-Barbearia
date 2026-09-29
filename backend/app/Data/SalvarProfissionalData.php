<?php

declare(strict_types=1);

namespace App\Data;

use App\Enums\Papel;

/**
 * Entrada de SalvarProfissional, já validada pelo SalvarProfissionalRequest. Sem comissão, o
 * profissional fica sem regra (caso do dono e das atendentes). Sem foto nova e sem pedido de
 * remoção, a foto atual fica como está; foto nova vence o pedido de remoção.
 */
final readonly class SalvarProfissionalData
{
    public function __construct(
        public string $nome,
        public Papel $papel,
        public ?int $nivel,
        public bool $fazAtendimento,
        public bool $ativo,
        public ?RegraComissaoData $comissao,
        /** Salário fixo por mês em reais ("600.00"); null = sem salário fixo. */
        public ?string $salarioFixo = null,
        public ?FotoEnviadaData $foto = null,
        public bool $removerFoto = false,
    ) {}
}
