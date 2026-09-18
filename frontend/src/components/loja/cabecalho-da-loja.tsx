import { Link } from '@inertiajs/react';
import { Plus } from 'lucide-react';
import LojaController from '@/actions/App/Http/Controllers/Loja/LojaController';
import { Button } from '@/components/ui/button';

/** Marca da loja: o brasão da Stally's com o nome "Stally's Shop" e, para o dono, o novo produto. */
export default function CabecalhoDaLoja({
    podeGerenciar,
}: {
    podeGerenciar: boolean;
}) {
    return (
        <div className="flex flex-wrap items-center justify-between gap-4">
            <div className="flex items-center gap-4">
                <img
                    src="/logo-stallys.png"
                    alt=""
                    className="size-16 object-contain dark:invert"
                />
                <div>
                    <h1 className="text-2xl font-semibold tracking-tight">
                        Stally's Shop
                    </h1>
                    <p className="text-muted-foreground text-sm">
                        Produtos vendidos no balcão, com a comissão de quem
                        vende.
                    </p>
                </div>
            </div>
            {podeGerenciar && (
                <Button asChild>
                    <Link href={LojaController.create()}>
                        <Plus />
                        Novo produto
                    </Link>
                </Button>
            )}
        </div>
    );
}
