<?php

declare(strict_types=1);

namespace App\Http\Requests\Cardapio;

use App\Models\Agendamento;
use App\Models\EstiloDeCorte;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Corte do cardápio escolhido para um horário (rota agenda.corte.update). Null limpa a escolha.
 */
class EscolherCorteRequest extends FormRequest
{
    public function authorize(): bool
    {
        $agendamento = $this->route('agendamento');

        return $agendamento instanceof Agendamento && $this->user()?->can('escolherCorte', $agendamento) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'estilo_de_corte_id' => ['present', 'nullable', 'uuid', Rule::exists('estilos_de_corte', 'id')->where('ativo', true)],
        ];
    }

    public function estilo(): ?EstiloDeCorte
    {
        return $this->filled('estilo_de_corte_id')
            ? EstiloDeCorte::query()->findOrFail($this->string('estilo_de_corte_id')->value())
            : null;
    }
}
