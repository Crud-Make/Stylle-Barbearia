<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Leitura tipada de colunas cruas do banco (consultas com toBase() e joins), sem espalhar
 * "is_string" pelas Queries.
 */
final class Coluna
{
    public static function texto(mixed $valor): string
    {
        return is_scalar($valor) ? (string) $valor : '';
    }

    public static function textoOuNulo(mixed $valor): ?string
    {
        return $valor === null ? null : self::texto($valor);
    }

    public static function inteiro(mixed $valor): int
    {
        return is_numeric($valor) ? (int) $valor : 0;
    }
}
