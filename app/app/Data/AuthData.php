<?php

declare(strict_types=1);

namespace App\Data;

use Spatie\LaravelData\Data;

/**
 * Bloco "auth" das props compartilhadas: o usuário da sessão, ou null para visitante.
 */
final class AuthData extends Data
{
    public function __construct(
        public ?UserData $user,
    ) {}
}
