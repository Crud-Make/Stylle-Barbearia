<?php

declare(strict_types=1);

namespace App\Http\Requests\Cadastros;

use App\Models\Profissional;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Liberação de uma conta pendente (rota acesso.liberar): o dono escolhe quem ela é na equipe, entre
 * os integrantes ativos ainda sem login. Permissão pela UserPolicy (liberarAcesso).
 */
class LiberarAcessoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $conta = $this->route('conta');

        return $conta instanceof User && $this->user()?->can('liberarAcesso', $conta) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'profissional_id' => [
                'required',
                'uuid',
                Rule::exists('profissionais', 'id')->where('ativo', true)->whereNull('user_id'),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'profissional_id.required' => 'Escolha quem é essa pessoa na equipe.',
            'profissional_id.uuid' => 'Escolha um profissional da lista.',
            'profissional_id.exists' => 'Escolha um profissional da lista.',
        ];
    }

    public function profissional(): Profissional
    {
        return Profissional::query()->findOrFail($this->string('profissional_id')->value());
    }
}
