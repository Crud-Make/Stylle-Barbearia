<?php

declare(strict_types=1);

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\Papel;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Passkeys\Passkey;

/**
 * @property int $id
 * @property string $name
 * @property string|null $usuario
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Profissional|null $profissional
 */
#[Fillable(['name', 'usuario', 'email', 'password'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

    /**
     * A conta de quem digitou este login na tela de entrar: o nome de usuário ou o e-mail.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function porLogin(Builder $query, string $login): void
    {
        $login = mb_strtolower(trim($login));

        $query->where('usuario', $login)->orWhere('email', $login);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    /**
     * Contas criadas pelo cadastro que ainda não foram ligadas a ninguém da equipe, as mais antigas
     * primeiro: são os pedidos de acesso que o dono libera ou recusa.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function aguardandoAcesso(Builder $query): void
    {
        $query->whereDoesntHave('profissional')->oldest();
    }

    /**
     * Integrante da equipe ligado a este login, quando houver.
     *
     * @return HasOne<Profissional, $this>
     */
    public function profissional(): HasOne
    {
        return $this->hasOne(Profissional::class);
    }

    /**
     * Papel na equipe de quem está logado. Sem profissional vinculado, ou com ele desativado,
     * não há papel: a pessoa não acessa nada da barbearia.
     */
    public function papel(): ?Papel
    {
        $profissional = $this->profissional;

        return $profissional !== null && $profissional->ativo ? $profissional->papel : null;
    }

    /**
     * Chaves de acesso para a tela de segurança: só as colunas exibidas, as mais recentes primeiro.
     *
     * @return Collection<int, Passkey>
     */
    public function chavesDeAcessoRecentes(): Collection
    {
        return $this->passkeys()
            ->select(['id', 'name', 'credential', 'created_at', 'last_used_at'])
            ->latest()
            ->get();
    }
}
