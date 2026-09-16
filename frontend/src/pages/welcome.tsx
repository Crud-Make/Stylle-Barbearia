import { Head, Link, usePage } from '@inertiajs/react';
import AppLogoIcon from '@/components/app-logo-icon';
import { Button } from '@/components/ui/button';
import { dashboard, login } from '@/routes';

export default function Welcome() {
    const { auth, name } = usePage().props;

    return (
        <>
            <Head title="Início" />

            <main className="bg-background text-foreground flex min-h-screen flex-col items-center justify-center gap-6 p-6 text-center">
                <AppLogoIcon className="size-24" />

                <div className="space-y-1">
                    <h1 className="text-2xl font-semibold tracking-tight">
                        {name}
                    </h1>
                    <p className="text-muted-foreground text-sm">
                        Sistema interno da barbearia
                    </p>
                </div>

                <Button asChild size="lg">
                    {auth.user ? (
                        <Link href={dashboard()}>Ir para o painel</Link>
                    ) : (
                        <Link href={login()}>Entrar</Link>
                    )}
                </Button>
            </main>
        </>
    );
}
