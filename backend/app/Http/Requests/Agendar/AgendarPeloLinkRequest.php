<?php

declare(strict_types=1);

namespace App\Http\Requests\Agendar;

use App\Data\Agendar\AgendarPeloLinkData;
use App\Support\Hoje;
use App\Support\Telefone;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Cliente marcando pelo link (rota agendar.marcar). Não tem login: o abuso é contido pelo limite
 * de tentativas da rota. Se o horário cabe na agenda e na janela do link, quem decide é a Action.
 */
class AgendarPeloLinkRequest extends FormRequest
{
    /** Página aberta: qualquer pessoa com o link pode marcar. */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'chave_idempotencia' => ['required', 'uuid'],
            'nome' => ['required', 'string', 'min:2', 'max:80'],
            'telefone' => ['required', 'string', 'regex:/^\+55\d{10,11}$/'],
            'profissional_id' => ['required', 'uuid', Rule::exists('profissionais', 'id')->where('ativo', true)->where('faz_atendimento', true)],
            'data' => ['required', 'date_format:Y-m-d'],
            'hora' => ['required', 'date_format:H:i'],
            'servicos' => ['required', 'array', 'min:1', 'max:10'],
            'servicos.*' => ['uuid', 'distinct', Rule::exists('servicos', 'id')->where('ativo', true)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'telefone.regex' => 'Informe o WhatsApp com DDD, como (61) 99999-8888.',
            'servicos.required' => 'Escolha ao menos um serviço.',
            'profissional_id.required' => 'Escolha o barbeiro.',
            'hora.required' => 'Escolha o horário.',
        ];
    }

    public function toData(): AgendarPeloLinkData
    {
        /** @var list<string> $servicos */
        $servicos = array_values($this->array('servicos'));

        return new AgendarPeloLinkData(
            chaveIdempotencia: $this->string('chave_idempotencia')->value(),
            nome: $this->string('nome')->squish()->value(),
            telefone: $this->string('telefone')->value(),
            profissionalId: $this->string('profissional_id')->value(),
            inicio: CarbonImmutable::createFromFormat('Y-m-d H:i', $this->string('data').' '.$this->string('hora'), Hoje::FUSO) ?? abort(422),
            servicoIds: $servicos,
        );
    }

    /** O WhatsApp chega como o cliente digitou e é validado já em E.164. */
    protected function prepareForValidation(): void
    {
        $telefone = $this->input('telefone');

        if (is_string($telefone) && trim($telefone) !== '') {
            $this->merge(['telefone' => Telefone::normalizar($telefone) ?? $telefone]);
        }
    }
}
