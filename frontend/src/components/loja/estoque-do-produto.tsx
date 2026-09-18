import MovimentarEstoque from '@/components/loja/movimentar-estoque';
import { cn } from '@/lib/utils';
import type { ProdutoDaLojaData } from '@/types';

/** Situação do estoque pelo número: sem contagem, esgotado, acabando (no mínimo ou abaixo) ou ok. */
export function situacaoDoEstoque(produto: ProdutoDaLojaData): {
    texto: string;
    classe: string;
} {
    if (produto.estoque === null) {
        return { texto: 'Sem contagem', classe: 'text-muted-foreground' };
    }

    if (produto.estoque === 0) {
        return { texto: 'Esgotado', classe: 'text-red-600 dark:text-red-400' };
    }

    return produto.estoque <= produto.estoqueMinimo
        ? { texto: 'Acabando', classe: 'text-amber-600 dark:text-amber-400' }
        : {
              texto: 'Em estoque',
              classe: 'text-emerald-600 dark:text-emerald-400',
          };
}

/** Estoque do produto em destaque, a situação e, para o dono, os botões de entrada e saída. */
export default function EstoqueDoProduto({
    produto,
    podeGerenciar,
}: {
    produto: ProdutoDaLojaData;
    podeGerenciar: boolean;
}) {
    const situacao = situacaoDoEstoque(produto);

    return (
        <div className="flex flex-wrap items-end justify-between gap-3 border-t pt-4">
            <div className="flex flex-col">
                <span className="flex items-baseline gap-1.5">
                    <span className="text-2xl font-semibold tabular-nums">
                        {produto.estoque ?? '—'}
                    </span>
                    <span className="text-muted-foreground text-sm">
                        em estoque
                    </span>
                </span>
                <span className={cn('text-xs font-medium', situacao.classe)}>
                    {situacao.texto}
                    {produto.estoque !== null &&
                        ` · mínimo ${produto.estoqueMinimo}`}
                </span>
            </div>
            {podeGerenciar && (
                <div className="flex gap-1.5">
                    <MovimentarEstoque produto={produto} tipo="entrada" />
                    <MovimentarEstoque produto={produto} tipo="saida" />
                </div>
            )}
        </div>
    );
}
