<?php

declare(strict_types=1);

namespace App\Data\Planos;

use Spatie\LaravelData\Data;

/**
 * Uma fileira de quadradinhos da aba Planos: o serviço ("Cabelo"; no combo, "Cabelo ou Barba"),
 * quantos usos cabem e os já usados, do mais antigo ao mais novo.
 */
final class LinhaDoPlanoData extends Data
{
    /**
     * @param  list<UsoDoPlanoData>  $usos
     */
    public function __construct(
        public string $servico,
        public int $total,
        public array $usos,
    ) {}
}
