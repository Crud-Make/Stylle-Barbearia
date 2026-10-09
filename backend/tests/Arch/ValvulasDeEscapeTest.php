<?php

declare(strict_types=1);

use Symfony\Component\Yaml\Yaml;

/*
|--------------------------------------------------------------------------
| Válvulas de escape do gate
|--------------------------------------------------------------------------
|
| As metas (PHPStan 9, complexidade 8/30, Deptrac sem violação, cobertura 90%, mutação 80%) só
| valem se ninguém as desligar. Aqui fica, verificado por máquina, o que qualidade.md proíbe:
| anotação que silencia ferramenta, baseline, parâmetro novo no phpstan.neon/deptrac.yaml, pasta
| tirada do <source>, --min baixado, teste pulado e ignoring() novo em teste de arquitetura.
|
| Mudar qualquer lista abaixo é mudar a regra: só com decisão explícita do usuário, e a mesma
| mudança atualiza .ai/guidelines/qualidade.md.
|
*/

/**
 * Anotações e diretivas que silenciam uma ferramenta, e onde cada uma é tolerada.
 *
 * @var array<string, list<string>>
 */
const DIRETIVAS_PROIBIDAS = [
    '@phpstan-ignore' => [],
    '@codeCoverageIgnore' => [],
    '@pest-mutate-ignore' => [],
    '@psalm-suppress' => [],
    'phpcs:ignore' => [],
    '@ts-ignore' => [],
    '@ts-expect-error' => [],
    '@ts-nocheck' => [],
    'eslint-disable' => [],
    'oxlint-disable' => [],
    '->skip(' => [],
    '->todo(' => [],
    'markTestIncomplete(' => [],
    // skipUnlessFortifyHas(): testes do starter kit para features do Fortify desligáveis.
    'markTestSkipped(' => ['tests/TestCase.php'],
];

/**
 * Pastas de domínio que o <source> do phpunit.xml tem de incluir.
 *
 * @var list<string>
 */
const PASTAS_DO_DOMINIO = [
    'app/Actions', 'app/Concerns', 'app/Data', 'app/Enums', 'app/Exceptions', 'app/Http', 'app/Models',
    'app/Policies', 'app/Queries', 'app/Rules', 'app/Support',
];

/**
 * Únicas exclusões do domínio: o scaffolding do starter kit.
 *
 * @var list<string>
 */
const EXCLUSOES_DO_DOMINIO = [
    'app/Actions/Fortify',
    'app/Concerns/PasswordValidationRules.php',
    'app/Concerns/ProfileValidationRules.php',
    'app/Http/Controllers/Controller.php',
    'app/Http/Controllers/Settings/ProfileController.php',
    'app/Http/Controllers/Settings/SecurityController.php',
    'app/Http/Middleware/HandleAppearance.php',
    'app/Http/Middleware/HandleInertiaRequests.php',
    'app/Http/Requests/Settings/PasswordUpdateRequest.php',
    'app/Http/Requests/Settings/ProfileDeleteRequest.php',
    'app/Http/Requests/Settings/ProfileUpdateRequest.php',
    'app/Http/Requests/Settings/TwoFactorAuthenticationRequest.php',
    'app/Models/User.php',
];

function raizDaAplicacao(): string
{
    return dirname(__DIR__, 2);
}

/**
 * Arquivos de código versionados da aplicação (PHP do backend e front em ../frontend/src), relativos a backend/.
 *
 * @return list<string>
 */
function arquivosDeCodigo(): array
{
    $raiz = raizDaAplicacao();
    $relativos = [];

    foreach (['app', 'bootstrap', 'config', 'database', 'routes', 'tests', '../frontend/src'] as $pasta) {
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator("{$raiz}/{$pasta}", FilesystemIterator::SKIP_DOTS)) as $arquivo) {
            $relativo = substr($arquivo->getPathname(), strlen($raiz) + 1);

            // Só código; fora os gerados que não vão para o git (cache do bootstrap, rotas do Wayfinder).
            if (in_array($arquivo->getExtension(), ['php', 'ts', 'tsx', 'js', 'jsx'], true)
                && preg_match('#^(bootstrap/cache|\.\./frontend/src/(actions|routes|wayfinder))/#', $relativo) !== 1) {
                $relativos[] = $relativo;
            }
        }
    }

    sort($relativos);

    return $relativos;
}

/**
 * @return array<string, mixed>
 */
function scriptsDoComposer(): array
{
    $composer = json_decode((string) file_get_contents(raizDaAplicacao().'/composer.json'), true, flags: JSON_THROW_ON_ERROR);

    return $composer['scripts'];
}

/**
 * @return array{include: list<string>, exclude: list<string>}
 */
function sourceDoPhpunit(): array
{
    $xml = simplexml_load_file(raizDaAplicacao().'/phpunit.xml');
    $caminhos = fn (string $secao): array => array_map(
        fn (SimpleXMLElement $no): string => (string) $no,
        $xml->xpath("/phpunit/source/{$secao}/*") ?: [],
    );

    return ['include' => $caminhos('include'), 'exclude' => $caminhos('exclude')];
}

it('has no directive that silences a quality tool or skips a test', function () {
    $encontradas = [];

    foreach (arquivosDeCodigo() as $arquivo) {
        if ($arquivo === 'tests/Arch/ValvulasDeEscapeTest.php') {
            continue;
        }

        $conteudo = (string) file_get_contents(raizDaAplicacao().'/'.$arquivo);

        foreach (DIRETIVAS_PROIBIDAS as $diretiva => $toleradaEm) {
            if (str_contains($conteudo, $diretiva) && ! in_array($arquivo, $toleradaEm, true)) {
                $encontradas[] = "{$arquivo}: {$diretiva}";
            }
        }
    }

    expect($encontradas)->toBe([]);
});

it('keeps PHPStan at level 9 with the complexity limits and nothing ignored', function () {
    $raiz = raizDaAplicacao();
    $config = Yaml::parseFile("{$raiz}/phpstan.neon");

    expect($config)->toHaveKeys(['includes', 'parameters'])->toHaveCount(2)
        ->and($config['includes'])->toBe([
            'vendor/larastan/larastan/extension.neon',
            'vendor/nesbot/carbon/extension.neon',
            'vendor/tomasvotruba/cognitive-complexity/config/extension.neon',
        ])
        ->and(array_keys($config['parameters']))->toBe(['paths', 'level', 'cognitive_complexity'])
        ->and($config['parameters']['level'])->toBe(9)
        ->and($config['parameters']['cognitive_complexity'])->toBe(['function' => 8, 'class' => 30])
        ->and($config['parameters']['paths'])->toContain('app/', 'bootstrap/app.php', 'config/', 'database/', 'routes/')
        ->and(glob("{$raiz}/*baseline*"))->toBe([]);
});

it('keeps Deptrac without baseline or skipped violations', function () {
    $config = Yaml::parseFile(raizDaAplicacao().'/deptrac.yaml');

    expect(array_keys($config))->toBe(['deptrac'])
        ->and(array_keys($config['deptrac']))->toBe(['paths', 'cache_file', 'layers', 'ruleset'])
        ->and($config['deptrac']['paths'])->toBe(['./app']);
});

it('measures the whole domain and excludes only the starter kit', function () {
    $source = sourceDoPhpunit();

    expect($source['include'])->toContain(...PASTAS_DO_DOMINIO)
        ->and($source['exclude'])->toBe(EXCLUSOES_DO_DOMINIO);
});

it('keeps the gate steps and the coverage and mutation thresholds', function () {
    $scripts = scriptsDoComposer();
    $mutacao = implode("\n", $scripts['test:mutate']);

    preg_match('/--ignore=(\S+)/', $mutacao, $ignorados);

    // No CI a suíte roda uma vez só, a da cobertura (gate:estatico + test:coverage); na máquina, gate.
    expect($scripts['ci'])->toBe(['Composer\Config::disableProcessTimeout', '@gate:estatico', '@test:coverage'])
        ->and($scripts['gate'])->toBe(['Composer\Config::disableProcessTimeout', '@gate:estatico', '@test'])
        ->and($scripts['gate:estatico'])->toBe([
            'Composer\Config::disableProcessTimeout',
            '@php artisan config:clear --ansi',
            '@lint:check',
            '@types:check',
            '@arch:layers',
            '@types:generate:check',
            '@php artisan wayfinder:generate --with-form --path=../frontend/src --ansi',
            'npm --prefix ../frontend run check',
            'npm --prefix ../frontend run types:check',
            'npm --prefix ../frontend run test',
        ])
        ->and($scripts['test'])->toBe(['@php artisan config:clear --ansi', '@db:test:up', 'pest --parallel'])
        ->and($scripts['types:check'])->toBe(['phpstan analyse --memory-limit=512M'])
        ->and($scripts['arch:layers'])->toBe(['deptrac analyse --no-progress', 'deptrac debug:unassigned'])
        ->and(implode("\n", $scripts['test:coverage']))
        ->toContain("bash -c 'pest --coverage --min=90 --parallel --coverage-clover=storage/framework/testing/cobertura.xml ||")
        ->toContain('@php tests/cobertura-por-arquivo.php storage/framework/testing/cobertura.xml 90 app/Actions app/Policies app/Rules')
        ->and($mutacao)->toContain("bash -c 'pest --mutate --everything --covered-only --parallel --min=80 --ignore=")
        ->and(explode(',', $ignorados[1] ?? ''))->toBe(EXCLUSOES_DO_DOMINIO);
});

it('ignores only the Fortify contracts in architecture tests', function () {
    $ignorados = [];

    foreach (glob(__DIR__.'/*.php') ?: [] as $arquivo) {
        preg_match_all('/->ignoring\(([^)]*)\)/', (string) file_get_contents($arquivo), $chamadas);

        foreach ($chamadas[1] as $argumento) {
            $ignorados[] = basename($arquivo).': '.$argumento;
        }
    }

    expect($ignorados)->toBe(array_fill(0, 3, "CamadasTest.php: 'App\\Actions\\Fortify'"));
});

it('keeps the front-end size limits and layer rules in the linter config', function () {
    $config = (string) file_get_contents(dirname(__DIR__, 3).'/frontend/vite.config.ts');

    expect($config)
        ->toMatch("/'max-lines': \[\s*'error',\s*\{ max: 150, skipBlankLines: true, skipComments: true \}/")
        ->toMatch("/'max-lines-per-function': \[\s*'error',\s*\{ max: 80, skipBlankLines: true, skipComments: true \}/")
        ->toContain("files: ['src/pages/**']", "files: ['src/components/**', 'src/layouts/**']", "files: ['src/hooks/**']", "files: ['src/lib/**', 'src/schemas/**', 'src/types/**']")
        ->and(substr_count($config, "'no-restricted-imports'"))->toBe(4);
});
