<?php

declare(strict_types=1);

namespace App\Data;

use Carbon\CarbonImmutable;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

/**
 * Usuário autenticado como o front o enxerga: só o que as telas usam, nada de segredo de 2FA.
 *
 * Os nomes saem em snake_case (email_verified_at), como as colunas de users.
 */
#[MapName(SnakeCaseMapper::class)]
final class UserData extends Data
{
    public function __construct(
        public int $id,
        public string $name,
        /** Nome de usuário para entrar (null: entra só com o e-mail). */
        public ?string $usuario,
        public string $email,
        public ?CarbonImmutable $emailVerifiedAt,
    ) {}
}
