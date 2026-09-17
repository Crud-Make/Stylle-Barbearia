<?php

declare(strict_types=1);

namespace App\Data\Cardapio;

use App\Enums\CategoriaDeCorte;
use Spatie\LaravelData\Data;

/**
 * Um estilo na vitrine do cardápio: foto, descrição e o serviço que ele cobra (preço em centavos).
 */
final class EstiloDeCorteData extends Data
{
    public function __construct(
        public string $id,
        public string $nome,
        public ?string $descricao,
        public CategoriaDeCorte $categoria,
        public string $servicoId,
        public string $servico,
        public int $precoCentavos,
        public int $duracaoMin,
        public ?string $fotoUrl,
        public bool $ativo,
    ) {}
}
