import { cn } from '@/lib/utils';

/** Foto de referência de um corte; sem foto, um fundo neutro com a tesoura. */
export default function FotoDoEstilo({
    nome,
    fotoUrl,
    className,
}: {
    nome: string;
    fotoUrl: string | null;
    className?: string;
}) {
    if (fotoUrl === null) {
        return (
            <div
                role="img"
                aria-label={`${nome}, sem foto`}
                className={cn(
                    'bg-muted text-muted-foreground flex items-center justify-center text-5xl',
                    className,
                )}
            >
                ✂️
            </div>
        );
    }

    return (
        <img
            src={fotoUrl}
            alt={nome}
            loading="lazy"
            className={cn('bg-muted object-cover', className)}
        />
    );
}
