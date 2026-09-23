<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Conversão de dinheiro sem ponto flutuante: o banco guarda decimal com duas casas ("19.90") e
 * o front recebe centavos inteiros (1990).
 */
final class Dinheiro
{
    /**
     * "19.90" → 1990; "45" → 4500; "-1.5" → -150.
     */
    public static function centavos(string $decimal): int
    {
        $negativo = str_starts_with($decimal, '-');
        [$reais, $fracao] = array_pad(explode('.', ltrim($decimal, '-'), 2), 2, '');
        $centavos = (int) $reais * 100 + (int) str_pad(substr($fracao, 0, 2), 2, '0');

        return $negativo ? -$centavos : $centavos;
    }

    /**
     * 1990 → "19.90"; -150 → "-1.50": centavos de volta ao decimal do banco.
     */
    public static function decimal(int $centavos): string
    {
        $absoluto = abs($centavos);

        return ($centavos < 0 ? '-' : '').intdiv($absoluto, 100).'.'.str_pad((string) ($absoluto % 100), 2, '0', STR_PAD_LEFT);
    }

    /**
     * Valor digitado na tela ("1.234,56", "150", "150,5", "R$ 30,00") como decimal do banco
     * ("1234.56"). Devolve o texto como veio quando não reconhece, para a validação recusar.
     */
    public static function doTexto(string $texto): string
    {
        $limpo = trim(str_replace(['R$', ' '], '', $texto));

        if (preg_match('/^\d{1,3}(\.\d{3})*(,\d{1,2})?$|^\d+(,\d{1,2})?$/', $limpo) === 1) {
            return str_replace(['.', ','], ['', '.'], $limpo);
        }

        return $limpo;
    }
}
