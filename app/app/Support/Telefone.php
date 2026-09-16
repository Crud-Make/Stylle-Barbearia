<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Telefone no formato internacional E.164 (+5561999998888), como os clientes são guardados.
 *
 * Aceita o número como a atendente digita: com ou sem máscara, com o zero de operadora ou com
 * o 55 sem o sinal de mais. Número com + é tratado como internacional e só perde a máscara.
 */
final class Telefone
{
    /**
     * O número em E.164, ou null quando não dá para reconhecer um telefone.
     */
    public static function normalizar(string $digitado): ?string
    {
        $digitos = preg_replace('/\D/', '', $digitado) ?? '';

        if (str_starts_with(trim($digitado), '+')) {
            return self::internacional($digitos);
        }

        $digitos = ltrim($digitos, '0');

        return match (strlen($digitos)) {
            10, 11 => '+55'.$digitos,
            12, 13 => str_starts_with($digitos, '55') ? '+'.$digitos : null,
            default => null,
        };
    }

    /**
     * Número já com código de país: E.164 admite de 8 a 15 dígitos.
     */
    private static function internacional(string $digitos): ?string
    {
        $tamanho = strlen($digitos);

        return $tamanho >= 8 && $tamanho <= 15 ? '+'.$digitos : null;
    }
}
