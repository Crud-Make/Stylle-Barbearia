import { useEffect } from 'react';
import { toast } from 'sonner';
import SenhaDoFinanceiro from '@/components/senha-do-financeiro';
import AppLayoutTemplate from '@/layouts/app/app-sidebar-layout';
import { novidadesNaoVistas } from '@/lib/novidades';
import type { BreadcrumbItem } from '@/types';

export default function AppLayout({
    breadcrumbs = [],
    children,
}: {
    breadcrumbs?: BreadcrumbItem[];
    children: React.ReactNode;
}) {
    useEffect(() => {
        novidadesNaoVistas().forEach((n) =>
            toast.info(`Atualização: ${n.texto}`, { duration: 8000 }),
        );
    }, []);

    return (
        <AppLayoutTemplate breadcrumbs={breadcrumbs}>
            {children}
            <SenhaDoFinanceiro />
        </AppLayoutTemplate>
    );
}
