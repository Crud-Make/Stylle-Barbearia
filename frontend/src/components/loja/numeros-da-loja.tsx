import { corDeEntrada } from '@/lib/cores';
import { emojiDoProduto } from '@/lib/emojis';
import { formatarCentavos } from '@/lib/formato';
import type { ProdutoDaLojaData } from '@/types';

function Numero({
    rotulo,
    valor,
    detalhe,
    destaque = false,
}: {
    rotulo: string;
    valor: string;
    detalhe: string;
    destaque?: boolean;
}) {
    return (
        <div className="flex flex-col gap-1 px-5 py-4 sm:px-6">
            <span className="text-muted-foreground text-sm">{rotulo}</span>
            <span
                className={`truncate text-2xl leading-8 font-semibold tracking-tight tabular-nums ${destaque ? corDeEntrada : ''}`}
            >
                {valor}
            </span>
            <span className="text-muted-foreground text-xs">{detalhe}</span>
        </div>
    );
}

/** O mês da loja em três números: quanto vendeu, quantas unidades e o campeão de vendas. */
export default function NumerosDaLoja({
    produtos,
}: {
    produtos: ProdutoDaLojaData[];
}) {
    const valor = produtos.reduce(
        (soma, p) => soma + p.vendidoNoMesCentavos,
        0,
    );
    const unidades = produtos.reduce((soma, p) => soma + p.vendidosNoMes, 0);
    const campeao = [...produtos].sort(
        (a, b) => b.vendidosNoMes - a.vendidosNoMes,
    )[0];

    return (
        <div className="bg-card grid divide-y rounded-xl border shadow-sm sm:grid-cols-3 sm:divide-x sm:divide-y-0">
            <Numero
                rotulo="Vendido no mês"
                valor={formatarCentavos(valor)}
                detalhe="em produtos da loja"
                destaque
            />
            <Numero
                rotulo="Unidades vendidas"
                valor={String(unidades)}
                detalhe={
                    unidades === 1
                        ? 'produto saiu no mês'
                        : 'produtos saíram no mês'
                }
            />
            <Numero
                rotulo="Mais vendido"
                valor={
                    campeao === undefined || campeao.vendidosNoMes === 0
                        ? '—'
                        : `${emojiDoProduto(campeao.nome)} ${campeao.nome}`
                }
                detalhe={
                    campeao === undefined || campeao.vendidosNoMes === 0
                        ? 'nenhuma venda ainda no mês'
                        : `${campeao.vendidosNoMes} ${campeao.vendidosNoMes === 1 ? 'unidade' : 'unidades'} no mês`
                }
            />
        </div>
    );
}
