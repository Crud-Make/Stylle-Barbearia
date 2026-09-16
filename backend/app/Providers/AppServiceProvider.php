<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\MovimentoExpositor;
use App\Policies\ExpositorPolicy;
use App\Policies\PainelPolicy;
use App\Support\DestinoDoBanco;
use Carbon\CarbonImmutable;
use Illuminate\Console\Events\CommandStarting;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use RuntimeException;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Comandos do Artisan que escrevem no banco ou abrem sessão livre nele.
     *
     * @var list<string>
     */
    private const array COMANDOS_QUE_ESCREVEM_NO_BANCO = [
        'db', 'db:seed', 'db:wipe', 'migrate', 'migrate:fresh', 'migrate:install', 'migrate:refresh',
        'migrate:reset', 'migrate:rollback', 'schema:dump', 'tinker',
    ];

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('ver-painel', [PainelPolicy::class, 'ver']);
        Gate::policy(MovimentoExpositor::class, ExpositorPolicy::class);
        $this->configureDefaults();
        $this->preventWritesOutsideLocalDatabases();
    }

    /**
     * Barra comando que escreve no banco quando a conexão não é um Postgres local (teste ou dev).
     *
     * prohibitDestructiveCommands depende de APP_ENV e nem cobre migrate. Liberação só explícita,
     * no próprio comando, para o deploy: DB_LIBERAR_ESCRITA_REMOTA=true php artisan migrate --force.
     */
    protected function preventWritesOutsideLocalDatabases(): void
    {
        Event::listen(function (CommandStarting $evento): void {
            if (! in_array($evento->command, self::COMANDOS_QUE_ESCREVEM_NO_BANCO, true)
                || config()->boolean('database.liberar_escrita_remota')) {
                return;
            }

            $conexao = $evento->input->getParameterOption('--database');
            $conexao = is_string($conexao) && $conexao !== '' ? $conexao : config()->string('database.default');
            $destino = DestinoDoBanco::daConexao(config()->array("database.connections.{$conexao}"));

            if ($destino->ehUmPostgresLocal()) {
                return;
            }

            throw new RuntimeException(sprintf(
                '"%s" recusado: a conexão [%s] aponta para %s, que não é um Postgres local (127.0.0.1:54329 teste ou 54330 dev). '
                .'Se é mesmo para escrever lá, rode com DB_LIBERAR_ESCRITA_REMOTA=true no próprio comando.',
                $evento->command,
                $conexao,
                $destino->descricao(),
            ));
        });
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
