<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\MovimentoExpositor;
use App\Pagamentos\GatewayDePagamento;
use App\Pagamentos\GatewayFalso;
use App\Policies\ExpositorPolicy;
use App\Policies\PainelPolicy;
use App\Support\DestinoDoBanco;
use Carbon\CarbonImmutable;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Console\Events\CommandStarting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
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
        $this->app->bind(GatewayDePagamento::class, fn (): GatewayDePagamento => self::gatewayDePagamento());
    }

    /**
     * Gateway de Pix escolhido em config('pagamentos.gateway'). O falso não vale dinheiro: em
     * produção ele é recusado, para nenhum horário ser confirmado sem Pix de verdade.
     */
    private static function gatewayDePagamento(): GatewayDePagamento
    {
        $gateway = config('pagamentos.gateway');

        if ($gateway === 'falso' && ! app()->isProduction()) {
            return new GatewayFalso;
        }

        throw new RuntimeException(sprintf('Gateway de pagamento indisponível neste ambiente: %s.', is_string($gateway) ? $gateway : '?'));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('ver-painel', [PainelPolicy::class, 'ver']);
        Gate::policy(MovimentoExpositor::class, ExpositorPolicy::class);
        $this->configureDefaults();
        $this->configureRateLimiters();
        $this->preventWritesOutsideLocalDatabases();
    }

    /**
     * Link público de agendamento: sem login, então limita quantas marcações saem de um IP e de um
     * mesmo telefone. Passou do limite, volta ao formulário com o aviso no campo "hora".
     */
    protected function configureRateLimiters(): void
    {
        RateLimiter::for('agendar-pelo-link', function (Request $request): array {
            $excesso = fn () => back()->withErrors(['hora' => 'Muitas tentativas de marcar. Tente de novo mais tarde ou chame a barbearia no WhatsApp.']);
            $telefone = preg_replace('/\D/', '', $request->string('telefone')->value()) ?? '';

            $limites = [Limit::perHour(10)->by('ip:'.$request->ip())->response($excesso)];

            // Sem telefone o envio nem passa da validação; não pode somar num contador comum a todos.
            return $telefone === '' ? $limites : [...$limites, Limit::perDay(8)->by('telefone:'.$telefone)->response($excesso)];
        });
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

        // Decisão do dono do projeto (16/09/2026): senha simples, só com mínimo de 6 caracteres, em todo ambiente.
        Password::defaults(fn (): Password => Password::min(6));
    }
}
