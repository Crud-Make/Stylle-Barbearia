<?php

declare(strict_types=1);

namespace App\Data;

use App\Models\Cliente;
use App\Support\Aniversario;
use App\Support\Hoje;
use Carbon\CarbonImmutable;
use Spatie\LaravelData\Data;

/**
 * Cliente como as telas de cadastro o mostram; o telefone vai em E.164. A última visita
 * ("2026-09-10"), os dias desde ela e o total de atendimentos só vêm preenchidos na listagem
 * (escopo paraListagem); fora dela ficam null e 0. O mesmo vale para a fidelidade do mês. O
 * aniversário vem como a tela mostra ("22/09" ou "22/09/1995").
 */
final class ClienteData extends Data
{
    public function __construct(
        public string $id,
        public string $nome,
        public ?string $telefone,
        public ?string $observacao,
        public ?string $aniversario,
        public ?string $cidade,
        public ?string $ultimaVisita,
        public ?int $diasSemVisita,
        public int $atendimentos,
        public FidelidadeData $fidelidade,
    ) {}

    public static function fromModel(Cliente $cliente): self
    {
        $ultimaVisita = $cliente->atendimentos_max_data === null
            ? null
            : CarbonImmutable::parse($cliente->atendimentos_max_data, Hoje::FUSO)->startOfDay();

        return new self(
            id: $cliente->id,
            nome: $cliente->nome,
            telefone: $cliente->telefone,
            observacao: $cliente->observacao,
            aniversario: Aniversario::paraTela($cliente->aniversario, $cliente->ano_nascimento),
            cidade: $cliente->cidade,
            ultimaVisita: $ultimaVisita?->toDateString(),
            diasSemVisita: $ultimaVisita === null ? null : (int) $ultimaVisita->diffInDays(Hoje::data()),
            atendimentos: $cliente->atendimentos_count ?? 0,
            fidelidade: FidelidadeData::doMes($cliente->atendimentos_no_mes_count ?? 0),
        );
    }
}
