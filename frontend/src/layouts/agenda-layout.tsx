import { usePage } from '@inertiajs/react';
import AppLayout from '@/layouts/app-layout';
import MeuLayout from '@/layouts/meu-layout';
import type { BreadcrumbItem } from '@/types';

/** Casca da Agenda: no app do barbeiro, a do app (cabeçalho enxuto e abas); no sistema, a de sempre. */
export default function AgendaLayout({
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

    return <AppLayout breadcrumbs={breadcrumbs}>{children}</AppLayout>;
}
