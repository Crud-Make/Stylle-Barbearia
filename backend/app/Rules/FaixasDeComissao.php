<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

/**
 * Faixas de uma regra de comissão: a primeira começa em 0 atendimentos e cada uma começa
 * depois da anterior. Comissão fixa é uma faixa só, a partir de 0.
 *
 * Faixa com "a_partir_de" ausente ou não inteiro fica para as regras do próprio campo.
 */
final class FaixasDeComissao implements ValidationRule
{
    /**
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $inicios = $this->inicios($value);

        if ($inicios === null || $inicios === []) {
            return;
        }

        if ($inicios[0] !== 0) {
            $fail('A primeira faixa deve começar em 0 atendimentos.');

            return;
        }

        if (! $this->crescentes($inicios)) {
            $fail('Cada faixa deve começar em mais atendimentos que a anterior.');
        }
    }

    /**
     * O "a_partir_de" de cada faixa, na ordem enviada; null se algum não for inteiro.
     *
     * @return list<int>|null
     */
    private function inicios(mixed $faixas): ?array
    {
        if (! is_array($faixas)) {
            return null;
        }

        $inicios = [];

        foreach ($faixas as $faixa) {
            $inicio = is_array($faixa) ? filter_var($faixa['a_partir_de'] ?? null, FILTER_VALIDATE_INT) : false;

            if ($inicio === false) {
                return null;
            }

            $inicios[] = $inicio;
        }

        return $inicios;
    }

    /**
     * @param  non-empty-list<int>  $inicios
     */
    private function crescentes(array $inicios): bool
    {
        for ($i = 1, $total = count($inicios); $i < $total; $i++) {
            if ($inicios[$i] <= $inicios[$i - 1]) {
                return false;
            }
        }

        return true;
    }
}
