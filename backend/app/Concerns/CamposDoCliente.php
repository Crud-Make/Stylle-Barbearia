<?php

declare(strict_types=1);

namespace App\Concerns;

use App\Models\Cliente;
use App\Rules\AniversarioValido;
use App\Support\Aniversario;
use App\Support\Telefone;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Campos do cliente que o cadastro e a marcação de horário (cliente novo) têm em comum. O prefixo
 * é "" no cadastro e "cliente_novo." na agenda. O telefone é validado já em E.164, para a
 * unicidade valer entre "(61) 99999-8888" e "61999998888".
 *
 * @phpstan-require-extends FormRequest
 */
trait CamposDoCliente
{
    /**
     * O aniversário é obrigatório ao cadastrar ("required" ou "required_with:cliente_novo") e opcional
     * ao editar ("nullable"), para não travar a alteração de quem veio da planilha sem ele.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    protected function regrasDoCliente(string $prefixo, string $presencaDoAniversario, ?string $ignorarId = null): array
    {
        return [
            $prefixo.'telefone' => ['nullable', 'string', 'regex:/^\+[1-9]\d{7,14}$/', Rule::unique(Cliente::class, 'telefone')->ignore($ignorarId)],
            $prefixo.'aniversario' => [$presencaDoAniversario, 'nullable', 'string', new AniversarioValido],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function mensagensDoCliente(string $prefixo): array
    {
        return [
            $prefixo.'telefone.regex' => 'Informe o telefone com DDD, como (61) 99999-8888.',
            $prefixo.'telefone.unique' => 'Este telefone já é de outro cliente.',
            $prefixo.'aniversario.required' => 'Informe o aniversário do cliente.',
            $prefixo.'aniversario.required_with' => 'Informe o aniversário do cliente.',
        ];
    }

    /**
     * Os campos já validados, prontos para o SalvarClienteData.
     *
     * @return array{nome: string, telefone: string|null, observacao: string|null, aniversario: string|null, anoNascimento: int|null}
     */
    protected function camposDoCliente(string $prefixo): array
    {
        $aniversario = $this->filled($prefixo.'aniversario') ? Aniversario::ler($this->string($prefixo.'aniversario')->value()) : null;

        return [
            'nome' => $this->string($prefixo.'nome')->squish()->value(),
            'telefone' => $this->filled($prefixo.'telefone') ? $this->string($prefixo.'telefone')->value() : null,
            'observacao' => $this->filled($prefixo.'observacao') ? $this->string($prefixo.'observacao')->trim()->value() : null,
            'aniversario' => $aniversario['aniversario'] ?? null,
            'anoNascimento' => $aniversario['ano'] ?? null,
        ];
    }

    /**
     * Telefone reconhecido vai em E.164; o que não dá para reconhecer segue como veio e cai no regex.
     */
    protected function normalizarTelefone(string $prefixo): void
    {
        $telefone = $this->input($prefixo.'telefone');

        if (! is_string($telefone) || trim($telefone) === '') {
            return;
        }

        $normalizado = Telefone::normalizar($telefone) ?? $telefone;
        $grupo = rtrim($prefixo, '.');

        $this->merge($grupo === ''
            ? ['telefone' => $normalizado]
            : [$grupo => [...(array) $this->input($grupo), 'telefone' => $normalizado]]);
    }
}
