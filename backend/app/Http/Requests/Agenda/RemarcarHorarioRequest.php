<?php

declare(strict_types=1);

namespace App\Http\Requests\Agenda;

use App\Data\Agenda\RemarcarHorarioData;
use App\Models\Agendamento;
use App\Support\Hoje;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Remarcação arrastando na grade (rota agenda.remarcar). Se cabe na agenda, quem decide é a Action.
 */
class RemarcarHorarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        $agendamento = $this->route('agendamento');

        return $agendamento instanceof Agendamento
            && $this->user()?->can('alterar', $agendamento) === true
            && $this->user()->can('marcarPara', [Agendamento::class, $this->string('profissional_id')->value()]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'profissional_id' => ['required', 'uuid', Rule::exists('profissionais', 'id')->where('ativo', true)->where('faz_atendimento', true)],
            'data' => ['required', 'date_format:Y-m-d'],
            'hora' => ['required', 'date_format:H:i'],
        ];
    }

    public function toData(): RemarcarHorarioData
    {
        return new RemarcarHorarioData(
            profissionalId: $this->string('profissional_id')->value(),
            inicio: CarbonImmutable::createFromFormat('Y-m-d H:i', $this->string('data').' '.$this->string('hora'), Hoje::FUSO) ?? abort(422),
        );
    }
}
