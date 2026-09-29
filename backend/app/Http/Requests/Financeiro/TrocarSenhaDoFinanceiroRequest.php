<?php

declare(strict_types=1);

namespace App\Http\Requests\Financeiro;

use App\Data\Financeiro\SenhaDoFinanceiroData;
use App\Models\FechamentoMensal;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Trocar a senha do Financeiro (rota financeiro.senha.trocar), de dentro dele: a senha nova
 * digitada duas vezes. Só o dono (FechamentoMensalPolicy::ver).
 */
class TrocarSenhaDoFinanceiroRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('ver', FechamentoMensal::class) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return ['senha' => self::regrasDaSenhaNova()];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return self::mensagens();
    }

    /**
     * Senha nova do Financeiro, ao criar ou trocar: de 4 a 100 caracteres, digitada duas vezes.
     *
     * @return list<string>
     */
    public static function regrasDaSenhaNova(): array
    {
        return ['required', 'string', 'min:4', 'max:100', 'confirmed'];
    }

    /**
     * @return array<string, string>
     */
    public static function mensagens(): array
    {
        return [
            'senha.required' => 'Digite a senha.',
            'senha.min' => 'A senha precisa de pelo menos 4 caracteres.',
            'senha.max' => 'A senha pode ter no máximo 100 caracteres.',
            'senha.confirmed' => 'As duas senhas não são iguais.',
        ];
    }

    public function toData(): SenhaDoFinanceiroData
    {
        return new SenhaDoFinanceiroData(senha: $this->string('senha')->value());
    }
}
