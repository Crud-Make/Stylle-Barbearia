import { Link } from '@inertiajs/react';
import { useMarca } from '@/hooks/use-marca';
import { home } from '@/routes';
import type { AuthLayoutProps } from '@/types';

/** Telas de entrada: o brasão completo em destaque, o título (quando há) e o formulário. */
export default function AuthSimpleLayout({
    children,
    title,
    description,
}: AuthLayoutProps) {
    const marca = useMarca();

    return (
        <div className="bg-background relative flex min-h-svh flex-col items-center justify-center gap-6 overflow-hidden p-6 md:p-10">
            <div className="relative w-full max-w-sm">
                <div className="flex flex-col gap-8">
                    <div className="flex flex-col items-center gap-5">
                        <Link href={home()} className="relative block">
                            <div
                                aria-hidden
                                className="pointer-events-none absolute top-1/2 left-1/2 hidden size-[640px] -translate-x-1/2 -translate-y-1/2 bg-[radial-gradient(closest-side,rgb(250_250_250/0.07),transparent)] dark:block"
                            />
                            <img
                                src={marca.logo}
                                alt={marca.nomeCompleto}
                                className={`relative h-auto w-[190px] object-contain md:w-60 ${marca.inverterNoEscuro}`}
                            />
                        </Link>

                        <div className="space-y-2 text-center">
                            {title && (
                                <h1 className="text-xl font-medium">{title}</h1>
                            )}
                            {description && (
                                <p className="text-muted-foreground text-center text-sm">
                                    {description}
                                </p>
                            )}
                        </div>
                    </div>
                    {children}
                </div>
            </div>
        </div>
    );
}
