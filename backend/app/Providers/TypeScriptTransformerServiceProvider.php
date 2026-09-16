<?php

declare(strict_types=1);

namespace App\Providers;

use Spatie\LaravelTypeScriptTransformer\LaravelData\LaravelDataTypeScriptTransformerExtension;
use Spatie\LaravelTypeScriptTransformer\TypeScriptTransformerApplicationServiceProvider;
use Spatie\TypeScriptTransformer\Transformers\EnumTransformer;
use Spatie\TypeScriptTransformer\TypeScriptTransformerConfigFactory;
use Spatie\TypeScriptTransformer\Writers\FlatModuleWriter;

/**
 * Geração dos tipos TypeScript a partir do PHP (composer types:generate).
 *
 * Entram as Data classes de app/Data e os enums de app/Enums, num único módulo versionado:
 * frontend/src/types/generated.ts. Sem manifest (o arquivo é regravado inteiro a cada
 * execução) e sem formatter do pacote: quem formata é o vp fmt, no mesmo script do composer.
 *
 * O pacote é dependência de desenvolvimento; bootstrap/providers.php só registra esta classe
 * quando ele está instalado.
 */
final class TypeScriptTransformerServiceProvider extends TypeScriptTransformerApplicationServiceProvider
{
    protected function configure(TypeScriptTransformerConfigFactory $config): void
    {
        $config
            ->extension(new LaravelDataTypeScriptTransformerExtension)
            ->transformer(EnumTransformer::class)
            ->transformDirectories(app_path('Data'), app_path('Enums'))
            ->outputDirectory(base_path('../frontend/src/types'))
            ->writer(new FlatModuleWriter('generated.ts'))
            ->withoutManifest();
    }
}
