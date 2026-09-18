import { Link } from '@inertiajs/react';
import AlternarTema from '@/components/alternar-tema';
import AppLogoIcon from '@/components/app-logo-icon';
import { Breadcrumbs } from '@/components/breadcrumbs';
import { SidebarTrigger } from '@/components/ui/sidebar';
import { dashboard } from '@/routes';
import type { BreadcrumbItem as BreadcrumbItemType } from '@/types';

/** Barra do topo: menu e trilha à esquerda, brasão centralizado levando ao painel e o tema à direita. */
export function AppSidebarHeader({
    breadcrumbs = [],
}: {
    breadcrumbs?: BreadcrumbItemType[];
}) {
    return (
        <header className="border-sidebar-border/50 relative flex h-20 shrink-0 items-center gap-2 border-b px-6 md:px-4">
            <div className="flex items-center gap-2">
                <SidebarTrigger className="-ml-1" />
                <Breadcrumbs breadcrumbs={breadcrumbs} />
            </div>
            <Link
                href={dashboard()}
                aria-label="Ir para o painel"
                className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2"
            >
                <AppLogoIcon className="h-16 w-auto" />
            </Link>
            <div className="ml-auto">
                <AlternarTema />
            </div>
        </header>
    );
}
