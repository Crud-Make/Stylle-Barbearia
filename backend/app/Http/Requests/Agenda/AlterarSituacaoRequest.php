<?php

declare(strict_types=1);

namespace App\Http\Requests\Agenda;

use App\Enums\StatusAgendamento;
use App\Models\Agendamento;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Falta ou cancelamento de um horário marcado (rota agenda.situacao).
 */
class AlterarSituacaoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $agendamento = $this->route('agendamento');

        return $agendamento instanceof Agendamento && $this->user()?->can('alterar', $agendamento) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(StatusAgendamento::class)->only([StatusAgendamento::Faltou, StatusAgendamento::Cancelado])],
        ];
    }

    public function situacao(): StatusAgendamento
    {
        return $this->enum('status', StatusAgendamento::class) ?? abort(422);
    }
}
