<?php

declare(strict_types=1);

namespace App\Http\Requests\Planos;

use App\Models\Assinatura;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Exclusão de um plano na aba Planos (rota planos.destroy). Não há campo, só a permissão
 * (AssinaturaPolicy, delete); a trava dos caixas abertos fica na ExcluirPlano.
 */
class ExcluirPlanoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $assinatura = $this->route('assinatura');

        return $assinatura instanceof Assinatura && $this->user()?->can('delete', $assinatura) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [];
    }
}
