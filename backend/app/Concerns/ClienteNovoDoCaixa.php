<?php

declare(strict_types=1);

namespace App\Concerns;

use App\Models\Cliente;
use App\Support\Telefone;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Cliente sem cadastro digitado no caixa (atendimento, correção, loja e combo): o nome e, opcional,
 * o WhatsApp. O telefone chega como digitado e é validado já em E.164; número de quem já é cliente
 * é recusado, para a atendente escolher o cadastro dele na busca em vez de criar outro.
 *
 * @phpstan-require-extends FormRequest
 */
trait ClienteNovoDoCaixa
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    protected function regrasDoClienteNovoDoCaixa(): array
    {
        return [
            'cliente_novo' => ['nullable', 'string', 'max:255'],
            'cliente_novo_telefone' => ['nullable', 'string', 'regex:/^\+[1-9]\d{7,14}$/', Rule::unique(Cliente::class, 'telefone')],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function mensagensDoClienteNovoDoCaixa(): array
    {
        return [
            'cliente_novo_telefone.regex' => 'Informe o telefone com DDD, como (61) 99999-8888.',
            'cliente_novo_telefone.unique' => 'Este telefone já é de outro cliente: escolha ele na busca.',
        ];
    }

    /**
     * O WhatsApp do cliente novo, só quando há um cliente novo (com cliente escolhido, é ignorado).
     */
    protected function telefoneDoClienteNovo(): ?string
    {
        return $this->filled('cliente_novo') && ! $this->filled('cliente_id') && $this->filled('cliente_novo_telefone')
            ? $this->string('cliente_novo_telefone')->value()
            : null;
    }

    /**
     * Telefone reconhecido vai em E.164; o que não dá para reconhecer segue como veio e cai no regex.
     */
    protected function normalizarTelefoneDoClienteNovo(): void
    {
        $telefone = $this->input('cliente_novo_telefone');

        if (is_string($telefone) && trim($telefone) !== '') {
            $this->merge(['cliente_novo_telefone' => Telefone::normalizar($telefone) ?? $telefone]);
        }
    }
}
