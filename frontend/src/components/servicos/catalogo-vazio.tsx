import { Link } from '@inertiajs/react';
import type { InertiaLinkProps } from '@inertiajs/react';
import { Plus, Scissors } from 'lucide-react';
import { Button } from '@/components/ui/button';

/** Estado vazio da tela inteira: nenhum serviço cadastrado ainda. */
export default function CatalogoVazio({
    novoEm,
}: {
    novoEm: NonNullable<InertiaLinkProps['href']> | null;
}) {
    return (
        <div className="bg-card flex flex-col items-center gap-4 rounded-xl border border-dashed px-6 py-16 text-center">
            <span className="bg-muted text-muted-foreground flex size-12 items-center justify-center rounded-full">
                <Scissors className="size-5" aria-hidden />
            </span>
            <div className="flex flex-col gap-1">
                <p className="font-semibold">Nenhum serviço cadastrado.</p>
                <p className="text-muted-foreground text-sm">
                    {novoEm === null
                        ? 'O dono da barbearia cadastra o catálogo com preço e duração.'
                        : 'Cadastre o primeiro com o preço de tabela e a duração.'}
                </p>
            </div>
            {novoEm !== null && (
                <Button asChild>
                    <Link href={novoEm}>
                        <Plus />
                        Cadastrar o primeiro
                    </Link>
                </Button>
            )}
        </div>
    );
}
