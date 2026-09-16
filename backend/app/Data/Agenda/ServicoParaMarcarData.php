<?php

declare(strict_types=1);

namespace App\Data\Agenda;

use App\Enums\CategoriaServico;
use Spatie\LaravelData\Data;

/**
 * Serviço ativo oferecido no formulário de marcar horário; a duração soma no fim do horário.
 */
final class ServicoParaMarcarData extends Data
{
    public function __construct(
        public string $id,
        public string $nome,
        public CategoriaServico $categoria,
        public int $duracaoMin,
        public int $precoCentavos,
    ) {}
}
