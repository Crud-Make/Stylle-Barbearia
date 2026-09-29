<?php

declare(strict_types=1);

namespace App\Http\Requests\Cadastros;

use App\Data\FaixaComissaoData;
use App\Data\FotoEnviadaData;
use App\Data\RegraComissaoData;
use App\Data\SalvarProfissionalData;
use App\Enums\Papel;
use App\Enums\Periodo;
use App\Models\Profissional;
use App\Rules\FaixasDeComissao;
use App\Support\Dinheiro;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;

/**
 * Cadastro e alteração de integrante da equipe com a regra de comissão
 * (rotas profissionais.store e profissionais.update).
 *
 * Sem "recebe_comissao", período e faixas são descartados e a regra é removida. A foto é opcional
 * (jpg, png ou webp até 2 MB); "remover_foto" tira a atual quando nenhuma nova é enviada.
 */
class SalvarProfissionalRequest extends FormRequest
{
    public function authorize(): bool
    {
        $profissional = $this->profissional();

        return $profissional === null
            ? $this->user()?->can('create', Profissional::class) === true
            : $this->user()?->can('update', $profissional) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:255'],
            'papel' => ['required', Rule::enum(Papel::class)],
            'nivel' => ['nullable', 'integer', 'min:1', 'max:3'],
            'faz_atendimento' => ['boolean'],
            'ativo' => ['boolean'],
            'recebe_comissao' => ['boolean'],
            'salario_fixo' => ['nullable', 'decimal:0,2', 'gt:0', 'max:99999.99'],
            'foto' => ['nullable', 'image', 'mimes:jpg,png,webp', 'max:2048'],
            'remover_foto' => ['boolean'],
            'periodo' => ['exclude_unless:recebe_comissao,true', 'required', Rule::enum(Periodo::class)],
            'faixas' => ['exclude_unless:recebe_comissao,true', 'required', 'array', 'min:1', new FaixasDeComissao],
            'faixas.*.a_partir_de' => ['exclude_unless:recebe_comissao,true', 'required', 'integer', 'min:0', 'max:100000'],
            'faixas.*.percentual' => ['exclude_unless:recebe_comissao,true', 'required', 'numeric', 'decimal:0,2', 'min:0', 'max:100'],
        ];
    }

    /**
     * Mensagens da foto espelhadas pelo schema Zod (frontend/src/schemas/cadastros/foto.ts).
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
            'salario_fixo.decimal' => 'Informe o salário em reais, como 600,00.',
            'salario_fixo.gt' => 'O salário deve ser maior que zero. Sem salário fixo, deixe em branco.',
            'salario_fixo.max' => 'O salário pode ser no máximo R$ 99.999,99.',
        ];
    }

    public function toData(): SalvarProfissionalData
    {
        return new SalvarProfissionalData(
            nome: $this->string('nome')->trim()->value(),
            papel: Papel::from($this->string('papel')->value()),
            nivel: $this->filled('nivel') ? $this->integer('nivel') : null,
            fazAtendimento: $this->boolean('faz_atendimento'),
            ativo: $this->boolean('ativo'),
            comissao: $this->boolean('recebe_comissao') ? $this->comissao() : null,
            salarioFixo: $this->filled('salario_fixo') ? $this->string('salario_fixo')->value() : null,
            foto: $this->foto(),
            removerFoto: $this->boolean('remover_foto'),
        );
    }

    /**
     * Checkbox desmarcado não é enviado: ausência vira false.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'faz_atendimento' => $this->boolean('faz_atendimento'),
            'ativo' => $this->boolean('ativo'),
            'recebe_comissao' => $this->boolean('recebe_comissao'),
            'remover_foto' => $this->boolean('remover_foto'),
        ]);

        $salario = $this->input('salario_fixo');

        if (is_string($salario) && trim($salario) !== '') {
            $this->merge(['salario_fixo' => Dinheiro::doTexto($salario)]);
        }
    }

    private function comissao(): RegraComissaoData
    {
        $faixas = [];

        foreach (array_keys($this->array('faixas')) as $indice) {
            $faixas[] = new FaixaComissaoData(
                aPartirDe: $this->integer("faixas.{$indice}.a_partir_de"),
                percentual: $this->string("faixas.{$indice}.percentual")->value(),
            );
        }

        return new RegraComissaoData(
            periodo: Periodo::from($this->string('periodo')->value()),
            faixas: $faixas,
        );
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

    private function profissional(): ?Profissional
    {
        $profissional = $this->route('profissional');

        return $profissional instanceof Profissional ? $profissional : null;
    }
}
