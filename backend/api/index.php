<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Entrada da função PHP na Vercel
|--------------------------------------------------------------------------
|
| O runtime vercel-php sobe o servidor embutido do PHP com este arquivo como router.
|
| - Arquivos do public/ (build do Vite, favicon, logos) saem daqui mesmo: o build do front roda
|   dentro da função (composer run vercel), então não há cópia estática deles na CDN. O
|   Cache-Control imutável do /build/ deixa a CDN guardar os assets depois do primeiro acesso.
| - O disco da função é só leitura, menos o /tmp: o storage do Laravel vai para lá.
|
*/

$publico = (string) realpath(dirname(__DIR__).'/public');
$caminho = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
$arquivo = realpath($publico.$caminho);

if ($arquivo !== false && is_file($arquivo) && str_starts_with($arquivo, $publico.'/') && ! str_ends_with($arquivo, '.php')) {
    $tipos = [
        'css' => 'text/css; charset=utf-8',
        'js' => 'text/javascript; charset=utf-8',
        'json' => 'application/json',
        'map' => 'application/json',
        'webmanifest' => 'application/manifest+json',
        'txt' => 'text/plain; charset=utf-8',
        'svg' => 'image/svg+xml',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'webp' => 'image/webp',
        'ico' => 'image/x-icon',
        'woff2' => 'font/woff2',
        'woff' => 'font/woff',
    ];

    header('Content-Type: '.($tipos[strtolower(pathinfo($arquivo, PATHINFO_EXTENSION))] ?? 'application/octet-stream'));
    header('Cache-Control: '.(str_starts_with($caminho, '/build/') ? 'public, max-age=31536000, immutable' : 'public, max-age=3600'));
    header('Content-Length: '.filesize($arquivo));
    readfile($arquivo);

    return;
}

$_ENV['LARAVEL_STORAGE_PATH'] = $_SERVER['LARAVEL_STORAGE_PATH'] = '/tmp/storage';

foreach (['app/private', 'app/public', 'framework/cache/data', 'framework/sessions', 'framework/views', 'logs'] as $pasta) {
    if (! is_dir("/tmp/storage/{$pasta}")) {
        mkdir("/tmp/storage/{$pasta}", 0755, true);
    }
}

require __DIR__.'/../public/index.php';
