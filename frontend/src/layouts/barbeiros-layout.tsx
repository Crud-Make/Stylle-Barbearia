import { usePage } from '@inertiajs/react';
import AbasDoApp from '@/components/meu/abas-do-app';
import AppLayout from '@/layouts/app-layout';
import MeuLayout from '@/layouts/meu-layout';
import type { BreadcrumbItem } from '@/types';

/**
 * Casca das telas de Barbeiros e do Ranking: no app do barbeiro, a mesma do Meu painel (cabeçalho
 * enxuto e as abas do app); no sistema completo, a casca de sempre, com o menu e as mesmas abas
 * (Ranking, Barbeiros, Financeiro).
 */
export default function BarbeirosLayout({
    breadcrumbs = [],
    children,
}: {
    breadcrumbs?: BreadcrumbItem[];
    children: React.ReactNode;
}) {
    const { areaDoBarbeiro } = usePage().props;

    if (areaDoBarbeiro) {
        return <MeuLayout>{children}</MeuLayout>;
    }

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <div className="pt-4">
                <AbasDoApp />
            </div>
            {children}
        </AppLayout>
    );
}
