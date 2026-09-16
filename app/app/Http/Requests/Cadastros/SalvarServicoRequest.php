<?php

declare(strict_types=1);

namespace App\Http\Requests\Cadastros;

use App\Data\SalvarServicoData;
use App\Enums\CategoriaServico;
use App\Models\Servico;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Cadastro e alteração de serviço (rotas servicos.store e servicos.update).
 */
class SalvarServicoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $servico = $this->servico();

        return $servico === null
            ? $this->user()?->can('create', Servico::class) === true
            : $this->user()?->can('update', $servico) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:255', Rule::unique(Servico::class)->ignore($this->servico()?->id)],
            'categoria' => ['required', Rule::enum(CategoriaServico::class)],
            'preco' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:99999999.99'],
            'duracao_min' => ['required', 'integer', 'min:1', 'max:1440'],
            'ativo' => ['boolean'],
        ];
    }

    public function toData(): SalvarServicoData
    {
        return new SalvarServicoData(
            nome: $this->string('nome')->trim()->value(),
            categoria: CategoriaServico::from($this->string('categoria')->value()),
            preco: $this->string('preco')->value(),
            duracaoMin: $this->integer('duracao_min'),
            ativo: $this->boolean('ativo'),
        );
    }

    /**
     * O checkbox desmarcado não é enviado: ausência vira false.
     */
    protected function prepareForValidation(): void
    {
        $this->merge(['ativo' => $this->boolean('ativo')]);
    }

    private function servico(): ?Servico
    {
        $servico = $this->route('servico');

        return $servico instanceof Servico ? $servico : null;
    }
}
