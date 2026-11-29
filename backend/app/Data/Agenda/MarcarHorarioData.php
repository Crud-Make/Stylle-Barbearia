<?php

declare(strict_types=1);

namespace App\Data\Agenda;

use App\Data\SalvarClienteData;
use App\Enums\OrigemAgendamento;
use Carbon\CarbonImmutable;

/**
 * Entrada de MarcarHorario, já validada. O fim não vem da tela: sai da soma das durações. A origem
 * só muda quando é o cliente quem marca pelo link. Sem cliente escolhido, o cliente novo (se veio) é
 * cadastrado junto com o horário. Com reservadoAte, o horário fica guardado esperando o Pix até
 * essa hora (link com pagamento).
 */
final readonly class MarcarHorarioData
{
    /**
     * @param  list<string>  $servicoIds
     */
    public function __construct(
        public string $chaveIdempotencia,
        public string $profissionalId,
        public ?string $clienteId,
        public CarbonImmutable $inicio,
        public array $servicoIds,
        public ?string $observacao,
        public ?string $estiloDeCorteId = null,
        public OrigemAgendamento $origem = OrigemAgendamento::Balcao,
        public ?SalvarClienteData $clienteNovo = null,
        public ?CarbonImmutable $reservadoAte = null,
    ) {}
}
