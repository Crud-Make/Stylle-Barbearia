<?php

declare(strict_types=1);

use App\Providers\AppServiceProvider;
use App\Providers\FortifyServiceProvider;
use App\Providers\TypeScriptTransformerServiceProvider;
use Spatie\LaravelTypeScriptTransformer\TypeScriptTransformerApplicationServiceProvider;

return [
    AppServiceProvider::class,
    FortifyServiceProvider::class,
    // Gerador de tipos TypeScript (composer types:generate): o pacote é dependência de dev e não
    // existe num composer install --no-dev. Se um make:provider regravar este arquivo, refazer.
    ...class_exists(TypeScriptTransformerApplicationServiceProvider::class)
        ? [TypeScriptTransformerServiceProvider::class]
        : [],
];
