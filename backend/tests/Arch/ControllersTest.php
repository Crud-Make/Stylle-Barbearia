<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Controller não monta consulta
|--------------------------------------------------------------------------
|
| Separação de responsabilidades: o controller recebe, autoriza, delega e responde. Filtro,
| ordenação, eager loading e SQL ficam em escopo nomeado do Model (#[Scope]) ou em método do
| Model; o controller só chama o escopo e busca o resultado (get, paginate, first).
|
| O Deptrac não enxerga chamada de método, por isso a checagem é por token: qualquer uso dos
| métodos de construção de consulta abaixo, ou da facade DB, dentro de app/Http/Controllers falha.
|
*/

/**
 * Métodos que montam consulta (Eloquent ou Query Builder).
 */
const METODOS_DE_CONSULTA = '/^(query|where\w*|orWhere\w*|orderBy\w*|latest|oldest|join\w*|leftJoin\w*|select\w*|groupBy|having\w*|load|loadMissing|withCount|withWhereHas)$/';

/**
 * Chamadas de construção de consulta num arquivo, como "linha: trecho".
 *
 * @return list<string>
 */
function consultasMontadasEm(string $arquivo): array
{
    $tokens = array_values(array_filter(
        PhpToken::tokenize((string) file_get_contents($arquivo)),
        fn (PhpToken $token): bool => ! $token->isIgnorable(),
    ));
    $achados = [];

    foreach ($tokens as $i => $token) {
        $proximo = $tokens[$i + 1] ?? null;
        $depois = $tokens[$i + 2] ?? null;

        if ($token->is(T_STRING) && $token->text === 'DB' && $proximo?->is(T_DOUBLE_COLON)) {
            $achados[] = "{$token->line}: DB::";

            continue;
        }

        $ehChamada = $token->is([T_OBJECT_OPERATOR, T_NULLSAFE_OBJECT_OPERATOR, T_DOUBLE_COLON])
            && $proximo?->is(T_STRING) && $depois?->text === '(';

        if (! $ehChamada) {
            continue;
        }

        $estatico = $token->is(T_DOUBLE_COLON);

        if (preg_match(METODOS_DE_CONSULTA, $proximo->text) === 1 || ($estatico && $proximo->text === 'with')) {
            $achados[] = "{$proximo->line}: {$token->text}{$proximo->text}()";
        }
    }

    return $achados;
}

it('keeps query building out of controllers', function () {
    $pasta = dirname(__DIR__, 2).'/app/Http/Controllers';
    $violacoes = [];

    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($pasta, FilesystemIterator::SKIP_DOTS)) as $arquivo) {
        if ($arquivo->getExtension() !== 'php') {
            continue;
        }

        foreach (consultasMontadasEm($arquivo->getPathname()) as $achado) {
            $violacoes[] = 'app/Http/Controllers/'.substr($arquivo->getPathname(), strlen($pasta) + 1).":{$achado}";
        }
    }

    expect($violacoes)->toBe([], "Controller montando consulta. Mova filtro/ordem/eager loading para um escopo #[Scope] do Model:\n".implode("\n", $violacoes));
});

it('detects the query building calls it forbids', function () {
    $arquivo = tempnam(sys_get_temp_dir(), 'controller');
    file_put_contents($arquivo, <<<'PHP'
        <?php
        $a = Servico::query()->where('ativo', true)->orderBy('nome')->get();
        $b = Profissional::with('regraComissao')->get();
        $profissional->load('faixas');
        DB::table('x')->get();
        $c = Cliente::paraListagem('ana')->paginate(25);
        return back()->with('status', 'ok');
        PHP);

    expect(consultasMontadasEm($arquivo))->toBe([
        '2: ::query()', '2: ->where()', '2: ->orderBy()',
        '3: ::with()',
        '4: ->load()',
        '5: DB::',
    ]);

    unlink($arquivo);
});
