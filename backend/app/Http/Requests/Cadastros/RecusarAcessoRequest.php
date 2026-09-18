<?php

declare(strict_types=1);

namespace App\Http\Requests\Cadastros;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Recusa de uma conta pendente (rota acesso.recusar): não há campo, só a permissão da UserPolicy
 * (recusarAcesso).
 */
class RecusarAcessoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $conta = $this->route('conta');

        return $conta instanceof User && $this->user()?->can('recusarAcesso', $conta) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [];
    }
}
