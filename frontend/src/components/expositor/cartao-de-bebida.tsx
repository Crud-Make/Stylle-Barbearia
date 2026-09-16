import AjustarEstoque from '@/components/expositor/ajustar-estoque';
import AlterarPreco from '@/components/expositor/alterar-preco';
import SituacaoDoEstoque from '@/components/expositor/situacao-do-estoque';
import { emojiDaBebida } from '@/lib/emojis';
import { formatarCentavos } from '@/lib/formato';
import type { BebidaDoExpositorData } from '@/types';

/** Uma bebida do expositor: preço, estoque em destaque, mínimo e, para o dono, ajuste e preço. */
export default function CartaoDeBebida({
    bebida,
    podeAjustar,
}: {
    bebida: BebidaDoExpositorData;
    podeAjustar: boolean;
}) {
    return (
        <div className="bg-card flex flex-col gap-4 rounded-xl border p-6 shadow-sm">
            <div className="flex items-start justify-between gap-3">
                <div className="flex min-w-0 flex-col">
                    <h3 className="truncate font-semibold">
                        <span aria-hidden>{emojiDaBebida(bebida.nome)}</span>{' '}
                        {bebida.nome}
                    </h3>
                    <span className="text-muted-foreground text-sm tabular-nums">
                        {formatarCentavos(bebida.precoCentavos)}
                    </span>
                </div>
                <SituacaoDoEstoque bebida={bebida} />
            </div>
            <div className="flex items-baseline gap-2">
                <span className="text-5xl leading-[52px] font-semibold tracking-tighter tabular-nums">
                    {bebida.estoque}
                </span>
                <span className="text-muted-foreground text-sm">
                    {bebida.estoque === 1 ? 'unidade' : 'unidades'}
                </span>
            </div>
            <div className="flex items-center justify-between gap-2">
                <span className="text-muted-foreground text-sm">
                    Mínimo {bebida.estoqueMinimo}
                </span>
                {podeAjustar && (
                    <div className="flex gap-1">
                        <AlterarPreco bebida={bebida} />
                        <AjustarEstoque bebida={bebida} />
                    </div>
                )}
            </div>
        </div>
    );
}
