<?php

declare(strict_types=1);

namespace App\Data\Acesso;

use Spatie\LaravelData\Data;

/**
 * Um nome na tela "Quem é você?" do app do barbeiro. fotoUrl nula sem foto: o botão mostra as iniciais.
 */
final class BarbeiroParaEntrarData extends Data
{
    public function __construct(
        public string $id,
        public string $nome,
        public ?string $fotoUrl,
    ) {}
}
