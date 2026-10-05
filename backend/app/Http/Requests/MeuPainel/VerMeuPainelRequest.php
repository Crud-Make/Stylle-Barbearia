<?php

declare(strict_types=1);

namespace App\Http\Requests\MeuPainel;

use App\Enums\JanelaDoPainel;
use App\Models\Profissional;
use App\Support\Hoje;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

/**
 * Meu painel (rota meu.painel), com o período (?janela=dia|semana|mes, padrão mês) e o dia
 * (?data=AAAA-MM-DD, até hoje, padrão hoje). Quem pode: ProfissionalPolicy::verMeuPainel; conta
 * ainda não liberada vai para a tela de espera, como no Painel.
 */
class VerMeuPainelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('verMeuPainel', Profissional::class) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'janela' => ['nullable', Rule::enum(JanelaDoPainel::class)],
            'data' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:'.Hoje::data()->toDateString()],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'data.before_or_equal' => 'Escolha um dia até hoje.',
        ];
    }

    public function janela(): JanelaDoPainel
    {
        return JanelaDoPainel::tryFrom($this->string('janela')->value()) ?? JanelaDoPainel::Mes;
    }

    /** O dia pedido, ou hoje no fuso da barbearia. */
    public function dia(): CarbonImmutable
    {
        $data = $this->string('data')->value();

        return ($data === '' ? null : CarbonImmutable::createFromFormat('!Y-m-d', $data, Hoje::FUSO)) ?? Hoje::data();
    }

    /** O profissional de quem está logado (a autorização já garantiu que existe). */
    public function profissional(): Profissional
    {
        return $this->user()->profissional ?? abort(403);
    }

    protected function failedAuthorization(): void
    {
        if ($this->user()?->papel() === null) {
            throw new HttpResponseException(redirect()->route('acesso.aguardando'));
        }

        parent::failedAuthorization();
    }
}
