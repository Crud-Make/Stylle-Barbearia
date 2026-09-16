import { Link } from '@inertiajs/react';
import {
    CupSoda,
    LayoutGrid,
    Scissors,
    UserCog,
    Users,
    Wallet,
} from 'lucide-react';
import CaixaController from '@/actions/App/Http/Controllers/Caixa/CaixaController';
import ClienteController from '@/actions/App/Http/Controllers/Cadastros/ClienteController';
import ProfissionalController from '@/actions/App/Http/Controllers/Cadastros/ProfissionalController';
import ServicoController from '@/actions/App/Http/Controllers/Cadastros/ServicoController';
import ExpositorController from '@/actions/App/Http/Controllers/Expositor/ExpositorController';
import AppLogo from '@/components/app-logo';
import { NavMain } from '@/components/nav-main';
import { NavUser } from '@/components/nav-user';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard } from '@/routes';
import type { NavItem } from '@/types';

const mainNavItems: NavItem[] = [
    {
        title: 'Painel',
        href: dashboard(),
        icon: LayoutGrid,
    },
    {
        title: 'Caixa',
        href: CaixaController.index(),
        icon: Wallet,
    },
    {
        title: 'Expositor',
        href: ExpositorController.index(),
        icon: CupSoda,
    },
    {
        title: 'Clientes',
        href: ClienteController.index(),
        icon: Users,
    },
    {
        title: 'Serviços',
        href: ServicoController.index(),
        icon: Scissors,
    },
    {
        title: 'Equipe',
        href: ProfissionalController.index(),
        icon: UserCog,
    },
];

export function AppSidebar() {
    return (
        <Sidebar collapsible="icon" variant="inset">
            <SidebarHeader>
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton size="lg" asChild>
                            <Link href={dashboard()} prefetch>
                                <AppLogo />
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>

            <SidebarContent>
                <NavMain items={mainNavItems} />
            </SidebarContent>

            <SidebarFooter>
                <NavUser />
            </SidebarFooter>
        </Sidebar>
    );
}
