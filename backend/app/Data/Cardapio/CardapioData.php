<?php

declare(strict_types=1);

namespace App\Data\Cardapio;

use Spatie\LaravelData\Data;

/**
 * Tela do cardápio: os estilos (com os inativos só para o dono) e os serviços para o formulário.
 */
final class CardapioData extends Data
{
    /**
     * @param  array<int, EstiloDeCorteData>  $estilos
     * @param  array<int, OpcaoDeServicoDoCardapioData>  $servicos
     */
    public function __construct(
        public array $estilos,
        public array $servicos,
    ) {}
}
