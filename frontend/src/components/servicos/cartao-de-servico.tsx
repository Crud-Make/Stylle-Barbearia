import { Link } from '@inertiajs/react';
import type { InertiaLinkProps } from '@inertiajs/react';
import { Clock, Pencil } from 'lucide-react';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    formatarDinheiro,
    formatarDuracao,
    nomesDeCategoria,
} from '@/lib/formato';
import { corDeEntrada } from '@/lib/cores';
import { cn } from '@/lib/utils';
import type { CategoriaServico } from '@/types';

/**
 * Um serviço do catálogo: nome, preço de tabela em destaque e duração. Inativo fica esmaecido.
 * Com `mostrarCategoria` exibe a categoria (usado na prévia do formulário).
 */
export default function CartaoDeServico({
    nome,
    categoria,
    preco,
    duracaoMin,
    ativo,
    editarEm = null,
    mostrarCategoria = false,
}: {
    nome: string;
    categoria: CategoriaServico;
    preco: string;
    duracaoMin: number;
    ativo: boolean;
    editarEm?: NonNullable<InertiaLinkProps['href']> | null;
    mostrarCategoria?: boolean;
}) {
    return (
        <article
            className={cn(
                'bg-card flex flex-col gap-5 rounded-xl border p-6 shadow-sm transition-colors',
                ativo
                    ? 'hover:border-foreground/20'
                    : 'bg-muted/40 shadow-none',
            )}
        >
            <div className="flex items-start justify-between gap-3">
                <div className="flex min-w-0 flex-col gap-1.5">
                    <h4
                        className={cn(
                            'truncate text-base leading-6 font-semibold',
                            !ativo && 'text-muted-foreground',
                        )}
                        title={nome}
                    >
                        {nome}
                    </h4>
                    <div className="flex flex-wrap gap-1.5 empty:hidden">
                        {mostrarCategoria && (
                            <Badge variant="secondary">
                                {nomesDeCategoria[categoria]}
                            </Badge>
                        )}
                        {!ativo && <Badge variant="outline">Inativo</Badge>}
                    </div>
                </div>
                {editarEm !== null && (
                    <Button
                        variant="ghost"
                        size="icon"
                        className="text-muted-foreground -mt-1.5 -mr-2 shrink-0"
                        asChild
                    >
                        <Link href={editarEm} aria-label={`Editar ${nome}`}>
                            <Pencil />
                        </Link>
                    </Button>
                )}
            </div>
            <div className="flex items-end justify-between gap-3">
                <span
                    className={cn(
                        'text-3xl leading-9 font-semibold tracking-tight tabular-nums',
                        ativo ? corDeEntrada : 'text-muted-foreground',
                    )}
                >
                    {formatarDinheiro(preco)}
                </span>
                <span className="text-muted-foreground flex items-center gap-1.5 pb-1 text-sm whitespace-nowrap">
                    <Clock className="size-4" aria-hidden />
                    {formatarDuracao(duracaoMin)}
                </span>
            </div>
        </article>
    );
}
