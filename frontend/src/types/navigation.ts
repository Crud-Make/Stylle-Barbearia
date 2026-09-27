import type { InertiaLinkProps } from '@inertiajs/react';
import type { LucideIcon } from 'lucide-react';

export type BreadcrumbItem = {
    title: string;
    href: NonNullable<InertiaLinkProps['href']>;
};

export type NavItem = {
    title: string;
    href: NonNullable<InertiaLinkProps['href']>;
    icon?: LucideIcon | null;
    isActive?: boolean;
    /** Número em destaque ao lado do item (ex.: pedidos de acesso na Equipe). */
    contador?: number;
    /**
     * Não carregar a página ao passar o mouse: a cópia do prefetch abriria a tela sem pedir a senha
     * (Financeiro).
     */
    semPrefetch?: boolean;
};
