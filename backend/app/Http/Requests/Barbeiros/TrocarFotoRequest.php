<?php

declare(strict_types=1);

namespace App\Http\Requests\Barbeiros;

use App\Data\FotoEnviadaData;
use App\Models\Profissional;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

/**
 * Foto nova na tela do barbeiro (rota barbeiros.foto): o dono troca a de qualquer um e cada um a
 * própria (ProfissionalPolicy::trocarFoto). Mesmas regras e mensagens da foto da equipe
 * (SalvarProfissionalRequest), espelhadas no front em src/schemas/cadastros/foto.ts.
 */
class TrocarFotoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $profissional = $this->route('profissional');

        return $profissional instanceof Profissional && $this->user()?->can('trocarFoto', $profissional) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'foto' => ['required', 'image', 'mimes:jpg,png,webp', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'foto.required' => 'Escolha uma foto.',
            'foto.uploaded' => 'Não foi possível enviar a foto. Use uma imagem de até 2 MB.',
            'foto.image' => 'A foto deve ser uma imagem JPG, PNG ou WebP.',
            'foto.mimes' => 'A foto deve ser uma imagem JPG, PNG ou WebP.',
            'foto.max' => 'A foto deve ter no máximo 2 MB.',
        ];
    }

    /**
     * A extensão sai do conteúdo do arquivo (já conferido por image e mimes), não do nome enviado.
     */
    public function foto(): FotoEnviadaData
    {
        $foto = $this->file('foto');
        $extensao = $foto instanceof UploadedFile ? $foto->extension() : null;
        abort_if(! $foto instanceof UploadedFile || $extensao === null, 422);

        return new FotoEnviadaData(caminhoTemporario: $foto->getPathname(), extensao: $extensao);
    }
}
