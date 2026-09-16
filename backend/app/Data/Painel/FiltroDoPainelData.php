<?php

declare(strict_types=1);

namespace App\Data\Painel;

use App\Models\User;
use Carbon\CarbonImmutable;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\Hidden;

/**
 * O que a Query do painel recebe: o dia e, para quem é barbeiro, o próprio id.
 */
#[Hidden]
final class FiltroDoPainelData extends Data
{
    public function __construct(
        public CarbonImmutable $data,
        public ?string $profissionalId = null,
    ) {}

    /**
     * Monta o filtro a partir de quem está logado e da query string (?data=Y-m-d).
     * Data ausente ou inválida cai em hoje no fuso da barbearia. Barbeiro só vê a si mesmo.
     */
    public static function doUsuario(User $user, ?string $data): self
    {
        $profissional = $user->profissional;

        return new self(
            data: self::diaValido($data) ?? CarbonImmutable::today('America/Sao_Paulo'),
            profissionalId: $user->papel()?->value === 'barbeiro' ? $profissional?->id : null,
        );
    }

    private static function diaValido(?string $data): ?CarbonImmutable
    {
        if ($data === null || preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $data, $partes) !== 1) {
            return null;
        }

        return checkdate((int) $partes[2], (int) $partes[3], (int) $partes[1])
            ? CarbonImmutable::createFromFormat('!Y-m-d', $data)
            : null;
    }
}
