import { Link } from '@inertiajs/react';
import { Plus } from 'lucide-react';
import LojaController from '@/actions/App/Http/Controllers/Loja/LojaController';
import { Button } from '@/components/ui/button';

/** Faixa da marca no topo da loja: o brasão da Stally's sobre preto, como na logo, e o novo produto. */
export default function VitrineDaLoja({
    podeGerenciar,
}: {
    podeGerenciar: boolean;
}) {
    return (
        <section className="relative overflow-hidden rounded-2xl bg-neutral-950 px-6 py-8 text-white ring-1 ring-white/10 sm:px-10">
            <div
                aria-hidden
                className="pointer-events-none absolute -top-24 -right-16 size-80 rounded-full bg-[radial-gradient(closest-side,rgb(255_255_255/0.10),transparent)]"
            />
            <div className="relative flex flex-wrap items-center justify-between gap-6">
                <div className="flex items-center gap-5">
                    <img
                        src="/logo-stallys.png"
                        alt=""
                        className="size-20 object-contain invert sm:size-24"
                    />
                    <div className="flex flex-col gap-1">
                        <span className="text-xs tracking-[0.35em] text-white/60 uppercase">
                            Barbearia
                        </span>
                        <h1 className="font-serif text-3xl tracking-wide sm:text-4xl">
                            Stally's Shop
                        </h1>
                        <p className="text-sm text-white/70">
                            Cuidado para cabelo e barba, direto do balcão.
                        </p>
                    </div>
                </div>
                {podeGerenciar && (
                    <Button asChild variant="secondary">
                        <Link href={LojaController.create()}>
                            <Plus />
                            Novo produto
                        </Link>
                    </Button>
                )}
            </div>
        </section>
    );
}
