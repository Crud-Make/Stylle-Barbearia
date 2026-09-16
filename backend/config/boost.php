<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Laravel Boost
|--------------------------------------------------------------------------
|
| Só as chaves que diferem do padrão do pacote; o resto vem de
| vendor/laravel/boost/config/boost.php (mergeConfigFrom mescla no primeiro nível).
|
| O projeto não usa Laravel Cloud. O Boost injeta a guideline "deployments" em todo
| boost:install/boost:update, mesmo com "cloud": false no boost.json; excluí-la aqui impede
| que a seção volte ao CLAUDE.md a cada regeneração.
|
*/

return [

    'guidelines' => [
        'exclude' => ['deployments'],
    ],

    'skills' => [
        'exclude' => ['deploying-to-cloud'],
    ],

];
