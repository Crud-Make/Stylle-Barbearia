<?php

declare(strict_types=1);

namespace App\Http\Requests\Settings;

use App\Concerns\ProfileValidationRules;
use App\Models\User;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProfileUpdateRequest extends FormRequest
{
    use ProfileValidationRules;

    /**
     * O usuário é guardado minúsculo e sem espaço nas pontas; vazio vira null (campo opcional).
     */
    protected function prepareForValidation(): void
    {
        $usuario = mb_strtolower(trim($this->string('usuario')->toString()));

        $this->merge(['usuario' => $usuario !== '' ? $usuario : null]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(#[CurrentUser] User $user): array
    {
        return $this->profileRules($user->id);
    }
}
