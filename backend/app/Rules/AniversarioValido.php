<?php

declare(strict_types=1);

namespace App\Rules;

use App\Support\Aniversario;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

/**
 * Aniversário digitado como "22/09" ou "22/09/1995", numa data que exista.
 */
final class AniversarioValido implements ValidationRule
{
    /**
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || Aniversario::ler($value) === null) {
            $fail('Informe o aniversário como 22/09 ou 22/09/1995.');
        }
    }
}
