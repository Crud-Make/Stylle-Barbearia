<?php

declare(strict_types=1);

namespace App\Data;

use Spatie\LaravelData\Data;

/**
 * Props que o HandleInertiaRequests compartilha com toda página.
 *
 * O tipo TypeScript (resources/js/types/generated.ts) sai desta classe via
 * composer types:generate e alimenta o sharedPageProps do Inertia no front.
 */
final class SharedPropsData extends Data
{
    public function __construct(
        public string $name,
        public AuthData $auth,
        public bool $sidebarOpen,
    ) {}
}
