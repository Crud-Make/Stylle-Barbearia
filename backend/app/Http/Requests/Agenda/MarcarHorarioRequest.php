<?php

declare(strict_types=1);

namespace App\Http\Requests\Agenda;

use App\Concerns\CamposDoCliente;
use App\Data\Agenda\MarcarHorarioData;
use App\Data\SalvarClienteData;
use App\Models\Agendamento;
use App\Support\Hoje;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Marcação de horário (rota agenda.marcar). Se o horário cabe na agenda, quem decide é a Action.
 * Sem cliente escolhido, vem o cliente novo (nome e aniversário obrigatórios; WhatsApp opcional).
 */
class MarcarHorarioRequest extends FormRequest
{
    use CamposDoCliente;

    public function authorize(): bool
    {
        return $this->user()?->can('marcar', Agendamento::class) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'chave_idempotencia' => ['required', 'uuid'],
            'profissional_id' => ['required', 'uuid', Rule::exists('profissionais', 'id')->where('ativo', true)->where('faz_atendimento', true)],
            'cliente_id' => ['nullable', 'uuid', Rule::exists('clientes', 'id')],
            'cliente_novo' => ['nullable', 'array:nome,aniversario,telefone'],
            'cliente_novo.nome' => ['required_with:cliente_novo', 'nullable', 'string', 'max:255'],
            ...$this->regrasDoCliente('cliente_novo.', 'required_with:cliente_novo'),
            'data' => ['required', 'date_format:Y-m-d'],
            'hora' => ['required', 'date_format:H:i'],
            'servicos' => ['required', 'array', 'min:1', 'max:10'],
            'servicos.*' => ['uuid', 'distinct', Rule::exists('servicos', 'id')->where('ativo', true)],
            'observacao' => ['nullable', 'string', 'max:500'],
            'estilo_de_corte_id' => ['nullable', 'uuid', Rule::exists('estilos_de_corte', 'id')->where('ativo', true)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'servicos.required' => 'Escolha ao menos um serviço.',
            'cliente_novo.nome.required_with' => 'Escreva o nome do cliente novo.',
            ...$this->mensagensDoCliente('cliente_novo.'),
        ];
    }

    public function toData(): MarcarHorarioData
    {
        /** @var list<string> $servicos */
        $servicos = array_values($this->array('servicos'));
        $observacao = $this->string('observacao')->trim()->value();

        return new MarcarHorarioData(
            chaveIdempotencia: $this->string('chave_idempotencia')->value(),
            profissionalId: $this->string('profissional_id')->value(),
            clienteId: $this->filled('cliente_id') ? $this->string('cliente_id')->value() : null,
            inicio: CarbonImmutable::createFromFormat('Y-m-d H:i', $this->string('data').' '.$this->string('hora'), Hoje::FUSO) ?? abort(422),
            servicoIds: $servicos,
            observacao: $observacao === '' ? null : $observacao,
            estiloDeCorteId: $this->filled('estilo_de_corte_id') ? $this->string('estilo_de_corte_id')->value() : null,
            clienteNovo: $this->filled('cliente_id') || ! $this->filled('cliente_novo.nome') ? null : new SalvarClienteData(...$this->camposDoCliente('cliente_novo.')),
        );
    }

    protected function prepareForValidation(): void
    {
        $this->normalizarTelefone('cliente_novo.');
    }
}
