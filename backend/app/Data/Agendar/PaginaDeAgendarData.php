<?php

declare(strict_types=1);

namespace App\Data\Agendar;

use App\Data\Agenda\ServicoParaMarcarData;
use Spatie\LaravelData\Data;

/**
 * Página pública de agendamento: quem atende, os serviços ativos e os dias abertos (AAAA-MM-DD).
 * Com pagarNoLink, o cliente paga o total no Pix para confirmar (config pagamentos.no_link).
 */
final class PaginaDeAgendarData extends Data
{
    /**
     * @param  array<int, BarbeiroParaAgendarData>  $barbeiros
     * @param  array<int, ServicoParaMarcarData>  $servicos
     * @param  array<int, string>  $dias
     */
    public function __construct(
        public array $barbeiros,
        public array $servicos,
        public array $dias,
        public bool $pagarNoLink = false,
    ) {}
}
