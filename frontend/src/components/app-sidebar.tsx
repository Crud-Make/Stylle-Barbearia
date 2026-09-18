import { Link, usePage } from '@inertiajs/react';
import ProfissionalController from '@/actions/App/Http/Controllers/Cadastros/ProfissionalController';
import AppLogo from '@/components/app-logo';
import { mainNavItems } from '@/components/header/nav-items';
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

export function AppSidebar() {
    const { pedidosDeAcesso } = usePage().props;
    const equipe = ProfissionalController.index().url;
    const itens = mainNavItems.map((item) =>
        typeof item.href !== 'string' && item.href.url === equipe
            ? { ...item, contador: pedidosDeAcesso }
            : item,
    );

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
                <NavMain items={itens} />
            </SidebarContent>

            <SidebarFooter>
                <NavUser />
            </SidebarFooter>
        </Sidebar>
    );
}
