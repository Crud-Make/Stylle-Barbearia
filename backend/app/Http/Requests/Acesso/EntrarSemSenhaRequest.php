<?php

declare(strict_types=1);

namespace App\Http\Requests\Acesso;

use App\Models\Profissional;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Config;

/**
 * Toque num nome da tela "Quem é você?": só no app do barbeiro (APP_AREA=barbeiro) e só para quem
 * aparece na lista (ativo, com login, sem ser o dono).
 */
class EntrarSemSenhaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Config::string('app.area') === 'barbeiro' && $this->usuario() instanceof User;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [];
    }

    /**
     * O login do barbeiro escolhido, ou null quando ele não pode entrar sem senha.
     */
    public function usuario(): ?User
    {
        $profissional = $this->route('profissional');

        if (! is_string($profissional)) {
            return null;
        }

        return Profissional::entramSemSenha()->whereKey($profissional)->first()?->user;
    }
}
