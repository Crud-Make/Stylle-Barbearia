<?php

declare(strict_types=1);

namespace App\Http\Requests\Cardapio;

use App\Data\Cardapio\SalvarEstiloDeCorteData;
use App\Data\FotoEnviadaData;
use App\Enums\CategoriaDeCorte;
use App\Models\EstiloDeCorte;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;

/**
 * Cadastro e alteração de estilo do cardápio (rotas cardapio.store e cardapio.update), com a foto.
 */
class SalvarEstiloDeCorteRequest extends FormRequest
{
    public function authorize(): bool
    {
        $estilo = $this->estilo();

        return $estilo === null
            ? $this->user()?->can('create', EstiloDeCorte::class) === true
            : $this->user()?->can('update', $estilo) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:80', Rule::unique(EstiloDeCorte::class)->ignore($this->estilo()?->id)],
            'descricao' => ['nullable', 'string', 'max:300'],
            'categoria' => ['required', Rule::enum(CategoriaDeCorte::class)],
            'servico_id' => ['required', 'uuid', Rule::exists('servicos', 'id')->where('ativo', true)],
            'foto' => ['nullable', 'image', 'mimes:jpg,png,webp', 'max:2048'],
            'remover_foto' => ['boolean'],
            'ativo' => ['boolean'],
        ];
    }

    /**
     * Mesmas mensagens da foto da equipe (SalvarProfissionalRequest), espelhadas no front.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'foto.uploaded' => 'Não foi possível enviar a foto. Use uma imagem de até 2 MB.',
            'foto.image' => 'A foto deve ser uma imagem JPG, PNG ou WebP.',
            'foto.mimes' => 'A foto deve ser uma imagem JPG, PNG ou WebP.',
            'foto.max' => 'A foto deve ter no máximo 2 MB.',
        ];
    }

    public function toData(): SalvarEstiloDeCorteData
    {
        $descricao = $this->string('descricao')->trim()->value();

        return new SalvarEstiloDeCorteData(
            nome: $this->string('nome')->trim()->value(),
            descricao: $descricao === '' ? null : $descricao,
            categoria: CategoriaDeCorte::from($this->string('categoria')->value()),
            servicoId: $this->string('servico_id')->value(),
            ativo: $this->boolean('ativo'),
            foto: $this->foto(),
            removerFoto: $this->boolean('remover_foto'),
        );
    }

    /**
     * Checkbox desmarcado não é enviado: ausência vira false.
     */
    protected function prepareForValidation(): void
    {
        $this->merge(['ativo' => $this->boolean('ativo'), 'remover_foto' => $this->boolean('remover_foto')]);
    }

    /**
     * A extensão sai do conteúdo do arquivo (já conferido por image e mimes), não do nome enviado.
     */
    private function foto(): ?FotoEnviadaData
    {
        $foto = $this->file('foto');
        $extensao = $foto instanceof UploadedFile ? $foto->extension() : null;

        return $foto instanceof UploadedFile && $extensao !== null
            ? new FotoEnviadaData(caminhoTemporario: $foto->getPathname(), extensao: $extensao)
            : null;
    }

    private function estilo(): ?EstiloDeCorte
    {
        $estilo = $this->route('estilo');

        return $estilo instanceof EstiloDeCorte ? $estilo : null;
    }
}
