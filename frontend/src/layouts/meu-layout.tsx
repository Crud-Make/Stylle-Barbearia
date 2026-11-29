import { Link, usePage } from '@inertiajs/react';
import { ArrowLeft } from 'lucide-react';
import AppLogoIcon from '@/components/app-logo-icon';
import AbasDoApp from '@/components/meu/abas-do-app';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { UserInfo } from '@/components/user-info';
import { UserMenuContent } from '@/components/user-menu-content';
import { useMarca } from '@/hooks/use-marca';
import { dashboard } from '@/routes';

/**
 * Casca do app do barbeiro: cabeçalho enxuto para o celular, sem o menu da barbearia, e as abas do
 * app (Ranking, Barbeiros, Financeiro). No sistema completo, um atalho volta para o Painel.
 */
export default function MeuLayout({ children }: { children: React.ReactNode }) {
    const { auth, areaDoBarbeiro } = usePage().props;
    const marca = useMarca();

    return (
        <div className="bg-background min-h-svh">
            <header className="bg-background/95 sticky top-0 z-10 border-b backdrop-blur">
                <div className="mx-auto flex h-14 w-full max-w-4xl items-center justify-between gap-3 px-4 md:px-6">
                    <div className="flex items-center gap-2">
                        {!areaDoBarbeiro && (
                            <Link
                                href={dashboard()}
                                className="text-muted-foreground hover:text-foreground"
                                aria-label="Voltar para o sistema"
                            >
                                <ArrowLeft className="size-5" />
                            </Link>
                        )}
                        <AppLogoIcon className="size-7" />
                        <span className="font-semibold">
                            {marca.nome} Barbeiro
                        </span>
                    </div>
                    {auth.user !== null && (
                        <DropdownMenu>
                            <DropdownMenuTrigger
                                className="flex items-center gap-2 rounded-md p-1"
                                aria-label="Minha conta"
                            >
                                <UserInfo user={auth.user} />
                            </DropdownMenuTrigger>
                            <DropdownMenuContent
                                className="min-w-56"
                                align="end"
                            >
                                <UserMenuContent user={auth.user} />
                            </DropdownMenuContent>
                        </DropdownMenu>
                    )}
                </div>
                {areaDoBarbeiro && <AbasDoApp />}
            </header>
            <main>{children}</main>
        </div>
    );
}
