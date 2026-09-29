<?php

declare(strict_types=1);

namespace App\Http\Requests\Financeiro;

use App\Data\Financeiro\SenhaDoFinanceiroData;
use App\Models\Configuracao;
use App\Models\FechamentoMensal;
use App\Rules\SenhaDoFinanceiroCorreta;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Entrar no Financeiro (rota financeiro.senha.entrar) com a senha própria dele. Enquanto a senha
 * não existe, esta mesma entrada a cria (digitada duas vezes). Só o dono (FechamentoMensalPolicy::ver).
 */
class EntrarNoFinanceiroRequest extends FormRequest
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
        return $this->criandoASenha()
            ? ['senha' => TrocarSenhaDoFinanceiroRequest::regrasDaSenhaNova()]
            : ['senha' => ['required', 'string', new SenhaDoFinanceiroCorreta]];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return TrocarSenhaDoFinanceiroRequest::mensagens();
    }

    /** Ainda não há senha do Financeiro: a entrada cria a primeira. */
    public function criandoASenha(): bool
    {
        return Configuracao::senhaDoFinanceiro() === null;
    }

    public function toData(): SenhaDoFinanceiroData
    {
        return new SenhaDoFinanceiroData(senha: $this->string('senha')->value());
    }
}
