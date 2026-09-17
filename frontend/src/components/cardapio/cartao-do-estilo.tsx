import type { ReactNode } from 'react';
import FotoDoEstilo from '@/components/cardapio/foto-do-estilo';
import { Badge } from '@/components/ui/badge';
import { nomesDeCategoriaDeCorte } from '@/lib/cardapio';
import { formatarCentavos, formatarDuracao } from '@/lib/formato';
import { cn } from '@/lib/utils';
import type { EstiloDeCorteData } from '@/types';

/**
 * Um corte na vitrine: foto grande com o nome por cima, descrição e o serviço que ele cobra.
 * `acao` fica no canto da foto (editar, para o dono); `escolhido` destaca o corte já escolhido.
 */
export default function CartaoDoEstilo({
    estilo,
    escolhido = false,
    acao,
}: {
    estilo: EstiloDeCorteData;
    escolhido?: boolean;
    acao?: ReactNode;
}) {
    return (
        <article
            className={cn(
                'bg-card group relative flex h-full flex-col overflow-hidden rounded-xl border text-left shadow-sm transition-colors',
                escolhido && 'border-primary ring-primary ring-2',
                !estilo.ativo && 'opacity-60',
            )}
        >
            <div className="relative">
                <FotoDoEstilo
                    nome={estilo.nome}
                    fotoUrl={estilo.fotoUrl}
                    className="aspect-[4/5] w-full transition-transform duration-300 group-hover:scale-[1.02]"
                />
                <div className="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent p-4 pt-12">
                    <h3 className="text-lg leading-tight font-semibold text-white">
                        {estilo.nome}
                    </h3>
                    <p className="text-xs text-white/80">
                        {nomesDeCategoriaDeCorte[estilo.categoria]}
                    </p>
                </div>
                <div className="absolute top-2 right-2 flex gap-1.5">
                    {escolhido && <Badge>✅ Escolhido</Badge>}
                    {!estilo.ativo && (
                        <Badge variant="secondary">Fora da vitrine</Badge>
                    )}
                    {acao}
                </div>
            </div>
            <div className="flex flex-1 flex-col gap-3 p-4">
                {estilo.descricao && (
                    <p className="text-muted-foreground line-clamp-2 text-sm">
                        {estilo.descricao}
                    </p>
                )}
                <p className="mt-auto flex items-baseline justify-between gap-2 text-sm">
                    <span className="truncate">{estilo.servico}</span>
                    <span className="shrink-0 font-semibold tabular-nums">
                        {formatarCentavos(estilo.precoCentavos)}
                        <span className="text-muted-foreground ml-1.5 font-normal">
                            · {formatarDuracao(estilo.duracaoMin)}
                        </span>
                    </span>
                </p>
            </div>
        </article>
    );
}
