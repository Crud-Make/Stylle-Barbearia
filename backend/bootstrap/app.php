<?php

declare(strict_types=1);

use App\Exceptions\AcessoIndisponivel;
use App\Exceptions\FiadoNaoAlterado;
use App\Exceptions\FiadoNaoRecebido;
use App\Exceptions\FotoNaoGravada;
use App\Exceptions\HorarioIndisponivel;
use App\Exceptions\MesEmAndamento;
use App\Http\Middleware\EsquecerSenhaDoFinanceiro;
use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\SoMeuPainelNaAreaDoBarbeiro;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Na Vercel o HTTPS termina no proxy dela: sem confiar no X-Forwarded-*, o Laravel gera
        // URLs http e o navegador bloqueia os assets.
        $middleware->trustProxies(at: '*');

        $middleware->encryptCookies(except: ['appearance', 'sidebar_state']);

        // O gateway de pagamento não tem o token da sessão; o aviso é conferido no próprio gateway.
        $middleware->validateCsrfTokens(except: ['webhooks/*']);

        $middleware->web(append: [
            HandleAppearance::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
            EsquecerSenhaDoFinanceiro::class,
            SoMeuPainelNaAreaDoBarbeiro::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*', 'webhooks/*') || $request->expectsJson(),
        );

        // A Vercel corta o começo de log longo e a pilha esconde a mensagem: uma linha curta só com ela
        // e o primeiro ponto do código da aplicação. Em produção a pilha longa não é gravada.
        $exceptions->report(function (Throwable $erro): bool {
            $daAplicacao = collect($erro->getTrace())->first(
                fn (array $passo): bool => str_contains($passo['file'] ?? '', '/app/'),
            );
            error_log(sprintf(
                'ERRO %s: %s em %s:%d | app: %s:%d',
                $erro::class, $erro->getMessage(), $erro->getFile(), $erro->getLine(),
                $daAplicacao['file'] ?? '-', $daAplicacao['line'] ?? 0,
            ));

            return ! App::isProduction();
        });

        // Regra de agenda recusada na Action volta ao formulário como erro do campo "hora".
        $exceptions->render(fn (HorarioIndisponivel $erro) => back()->withErrors(['hora' => $erro->getMessage()])->withInput());
        $exceptions->render(fn (MesEmAndamento $erro) => back()->withErrors(['mes' => $erro->getMessage()]));

        // "Recebi" recusado (já pago ou sem caixa de hoje aberto): o motivo aparece na tela do fiado.
        $exceptions->render(fn (FiadoNaoRecebido $erro) => back()->withErrors(['fiado' => $erro->getMessage()]));

        // Edição de débito já pago: o motivo aparece na tela dos inadimplentes.
        $exceptions->render(fn (FiadoNaoAlterado $erro) => back()->withErrors(['fiado' => $erro->getMessage()]));

        // Pedido de acesso que não dá mais para liberar ou recusar: o motivo aparece no diálogo.
        $exceptions->render(fn (AcessoIndisponivel $erro) => back()->withErrors(['acesso' => $erro->getMessage()]));

        // Disco de fotos fora do ar: o cadastro não é salvo e o erro aparece no campo "foto".
        $exceptions->render(fn (FotoNaoGravada $erro) => back()->withErrors(['foto' => $erro->getMessage()])->withInput());
    })->create();
