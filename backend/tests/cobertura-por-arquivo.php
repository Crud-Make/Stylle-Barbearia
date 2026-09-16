<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Cobertura mínima por arquivo
|--------------------------------------------------------------------------
|
| O pest --coverage --min=90 mede o domínio inteiro: uma Action pequena sem teste real some na
| média. Este script lê o Clover gerado pelo composer test:coverage e exige o mínimo em cada
| arquivo das pastas pedidas (regra de negócio e autorização). Arquivo das pastas que nem aparece
| no relatório também falha. Roda só pelo composer; não é um teste do Pest.
|
| Uso: php tests/cobertura-por-arquivo.php <clover.xml> <mínimo> <pasta> [<pasta>...]
|
*/

$clover = $argv[1] ?? null;
$minimo = $argv[2] ?? null;
$pastas = array_slice($argv, 3);

if (! is_string($clover) || ! is_file($clover) || ! is_numeric($minimo) || $pastas === []) {
    fwrite(STDERR, "uso: php tests/cobertura-por-arquivo.php <clover.xml> <mínimo> <pasta>...\n");
    exit(2);
}

$raiz = dirname(__DIR__);
$relatorio = simplexml_load_file($clover);

if ($relatorio === false) {
    fwrite(STDERR, "cobertura-por-arquivo: não consegui ler {$clover}.\n");
    exit(2);
}

/** @var array<string, float> $porArquivo */
$porArquivo = [];

foreach ($relatorio->xpath('//file') ?: [] as $arquivo) {
    $caminho = substr((string) $arquivo['name'], strlen($raiz) + 1);
    $linhas = (int) $arquivo->metrics['statements'];
    $cobertas = (int) $arquivo->metrics['coveredstatements'];
    $porArquivo[$caminho] = $linhas === 0 ? 100.0 : $cobertas / $linhas * 100;
}

$falhas = [];

foreach ($pastas as $pasta) {
    if (! is_dir("{$raiz}/{$pasta}")) {
        continue;
    }

    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator("{$raiz}/{$pasta}", FilesystemIterator::SKIP_DOTS)) as $arquivo) {
        $caminho = substr($arquivo->getPathname(), strlen($raiz) + 1);

        if ($arquivo->getExtension() !== 'php' || str_starts_with($caminho, 'app/Actions/Fortify/')) {
            continue;
        }

        $percentual = $porArquivo[$caminho] ?? null;

        if ($percentual === null) {
            $falhas[] = "{$caminho}: fora do relatório de cobertura (está no <source> do phpunit.xml?)";
        } elseif ($percentual < (float) $minimo) {
            $falhas[] = sprintf('%s: %.1f%% (mínimo %s%%)', $caminho, $percentual, $minimo);
        }
    }
}

if ($falhas !== []) {
    fwrite(STDERR, 'Cobertura por arquivo abaixo do mínimo em '.implode(', ', $pastas).":\n  ".implode("\n  ", $falhas)."\nEscreva o teste que exercita o arquivo; não tire a pasta desta lista.\n");
    exit(1);
}

echo 'Cobertura por arquivo ≥ '.$minimo.'% em '.implode(', ', $pastas).".\n";
