import { Link, router, usePage } from '@inertiajs/react';
import { ChevronLeft, LogOut } from 'lucide-react';
import BarbeiroController from '@/actions/App/Http/Controllers/Barbeiros/BarbeiroController';
import type { ReactNode } from 'react';
import { Button } from '@/components/ui/button';
import { logout } from '@/routes';

/**
 * Casca do app instalado no celular (PWA): só os Barbeiros, sem o menu do sistema. No topo, a logo
 * (ou o voltar, na tela de um barbeiro) e o Sair.
 */
export default function AppInstaladoLayout({
    children,
}: {
    children: ReactNode;
}) {
    const naLista = usePage().component === 'barbeiros/index';

    return (
        <div className="bg-background min-h-svh">
            <header className="bg-background/90 sticky top-0 z-10 border-b backdrop-blur">
                <div className="mx-auto flex h-14 w-full max-w-6xl items-center justify-between px-4">
                    {naLista ? (
                        <img
                            src="/logo-stallys.png"
                            alt="Stally's Barbearia"
                            className="h-8 w-auto object-contain dark:invert"
                        />
                    ) : (
                        <Button variant="ghost" size="sm" asChild>
                            <Link href={BarbeiroController.index()}>
                                <ChevronLeft />
                                Barbeiros
                            </Link>
                        </Button>
                    )}
                    <Button variant="ghost" size="sm" asChild>
                        <Link
                            href={logout()}
                            as="button"
                            onClick={() => router.flushAll()}
                        >
                            <LogOut />
                            Sair
                        </Link>
                    </Button>
                </div>
            </header>
            <main className="pb-10">{children}</main>
        </div>
    );
}
