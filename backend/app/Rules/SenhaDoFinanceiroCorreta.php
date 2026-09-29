<?php

declare(strict_types=1);

namespace App\Rules;

use App\Models\Configuracao;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Translation\PotentiallyTranslatedString;

/**
 * A senha digitada confere com a senha própria do Financeiro (não com a senha do login).
 */
final class SenhaDoFinanceiroCorreta implements ValidationRule
{
    /**
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $hash = Configuracao::senhaDoFinanceiro();

        if (! is_string($value) || $hash === null || ! Hash::check($value, $hash)) {
            $fail('Senha do Financeiro errada.');
        }
    }
}
