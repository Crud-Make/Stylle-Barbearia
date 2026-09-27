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
     * Pede a senha antes de entrar (Financeiro): o clique abre o modal da senha em vez de navegar, e o
     * link não faz prefetch (a cópia carregada abriria a tela sem pedir a senha).
     */
    pedeSenha?: boolean;
};
