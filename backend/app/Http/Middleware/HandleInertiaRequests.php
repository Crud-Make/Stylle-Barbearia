<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Data\AuthData;
use App\Data\MarcaData;
use App\Data\SharedPropsData;
use App\Data\UserData;
use App\Enums\Papel;
use App\Models\Configuracao;
use App\Models\FechamentoMensal;
use App\Models\Fiado;
use App\Models\Profissional;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * O formato vem de SharedPropsData, que também gera o tipo do sharedPageProps no front.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();

        $verFinanceiro = $user instanceof User && $user->can('ver', FechamentoMensal::class);

        $shared = new SharedPropsData(
            name: Config::string('marca.nome_completo'),
            marca: MarcaData::daConfig(),
            auth: new AuthData(user: $user instanceof User ? UserData::from($user) : null),
            sidebarOpen: ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
            pedidosDeAcesso: $user instanceof User && $user->papel() === Papel::Dono ? User::aguardandoAcesso()->count() : 0,
            verFinanceiro: $verFinanceiro,
            financeiroTemSenha: $verFinanceiro && Configuracao::senhaDoFinanceiro() !== null,
            verFiado: $user instanceof User && $user->can('viewAny', Fiado::class),
            verMeuPainel: $user instanceof User && $user->can('verMeuPainel', Profissional::class),
            areaDoBarbeiro: Config::string('app.area') === 'barbeiro',
        );

        return [
            ...parent::share($request),
            ...$shared->toArray(),
        ];
    }
}
