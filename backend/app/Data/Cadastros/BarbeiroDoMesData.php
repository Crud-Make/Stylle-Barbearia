<?php

declare(strict_types=1);

namespace App\Data\Cadastros;

use Spatie\LaravelData\Data;

/**
 * Um barbeiro no mês: cortes fechados no caixa, quantos foram de cliente com cadastro e o faturado em serviços
 * (null para quem não pode ver), além dos números da agenda do mês. fotoUrl nula sem foto: o cartão mostra as iniciais.
 */
final class BarbeiroDoMesData extends Data
{
    public function __construct(
        public string $id,
        public string $nome,
        public ?string $fotoUrl,
        public int $cortes,
        public int $comCadastro,
        public ?int $faturadoCentavos,
        public NumerosDaAgendaData $agenda,
    ) {}

    public function semFaturamento(): self
    {
        return new self($this->id, $this->nome, $this->fotoUrl, $this->cortes, $this->comCadastro, null, $this->agenda);
    }
}
