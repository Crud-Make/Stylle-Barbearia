import { Link } from '@inertiajs/react';
import { Pencil, ReceiptText } from 'lucide-react';
import LojaController from '@/actions/App/Http/Controllers/Loja/LojaController';
import EstoqueDoProduto from '@/components/loja/estoque-do-produto';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { corDeEntrada } from '@/lib/cores';
import { emojiDoProduto } from '@/lib/emojis';
import { formatarCentavos } from '@/lib/formato';
import { cn } from '@/lib/utils';
import type { ProdutoDaLojaData } from '@/types';

/** Barra do quanto o produto saiu no mês, perto do mais vendido, com unidades e valor. */
function VendasDoMes({
    produto,
    fatia,
}: {
    produto: ProdutoDaLojaData;
    fatia: number;
}) {
    return (
        <div className="flex flex-col gap-1.5">
            <div className="bg-muted h-1.5 overflow-hidden rounded-full">
                <div
                    className="h-full rounded-full bg-emerald-500"
                    style={{ width: `${fatia}%` }}
                />
            </div>
            <span className="text-muted-foreground text-xs tabular-nums">
                {produto.vendidosNoMes === 0
                    ? 'Nenhuma venda no mês'
                    : `${produto.vendidosNoMes} ${produto.vendidosNoMes === 1 ? 'vendido' : 'vendidos'} no mês · ${formatarCentavos(produto.vendidoNoMesCentavos)}`}
            </span>
        </div>
    );
}

/** Emoji, nome, selos de comissão e "Fora de venda", e o lápis de editar para o dono. */
function CabecalhoDoProduto({
    produto,
    podeGerenciar,
}: {
    produto: ProdutoDaLojaData;
    podeGerenciar: boolean;
}) {
    return (
        <div className="flex items-start gap-3">
            <span
                aria-hidden
                className="bg-muted grid size-12 shrink-0 place-items-center rounded-xl text-2xl"
            >
                {emojiDoProduto(produto.nome)}
            </span>
            <div className="flex min-w-0 flex-1 flex-col gap-1">
                <h3 className="truncate font-semibold" title={produto.nome}>
                    {produto.nome}
                </h3>
                <div className="flex flex-wrap gap-1.5">
                    {produto.comissaoPercentual !== null && (
                        <Badge variant="secondary">
                            comissão{' '}
                            {Number(produto.comissaoPercentual).toLocaleString(
                                'pt-BR',
                            )}
                            %
                        </Badge>
                    )}
                    {!produto.ativo && (
                        <Badge variant="outline">Fora de venda</Badge>
                    )}
                </div>
            </div>
            {podeGerenciar && (
                <Button
                    variant="ghost"
                    size="icon"
                    className="text-muted-foreground -mt-1.5 -mr-2 shrink-0"
                    asChild
                >
                    <Link
                        href={LojaController.edit(produto.id)}
                        aria-label={`Editar ${produto.nome}`}
                    >
                        <Pencil />
                    </Link>
                </Button>
            )}
        </div>
    );
}

/**
 * Um produto na vitrine: emoji, nome, preço em destaque, comissão e a barra do quanto saiu no mês
 * perto do mais vendido. Inativo fica esmaecido. Com `aoVerVendas` (só o dono), o botão "Vendas"
 * abre o modal com cada venda do produto.
 */
export default function CartaoDeProduto({
    produto,
    maisVendido,
    podeGerenciar,
    aoVerVendas,
}: {
    produto: ProdutoDaLojaData;
    maisVendido: number;
    podeGerenciar: boolean;
    aoVerVendas?: () => void;
}) {
    const fatia =
        maisVendido === 0
            ? 0
            : Math.round((produto.vendidosNoMes / maisVendido) * 100);

    return (
        <article
            className={cn(
                'bg-card flex flex-col gap-4 rounded-xl border p-5 shadow-sm transition-colors',
                produto.ativo
                    ? 'hover:border-foreground/20'
                    : 'bg-muted/40 opacity-70 shadow-none',
            )}
        >
            <CabecalhoDoProduto
                produto={produto}
                podeGerenciar={podeGerenciar}
            />
            <span
                className={cn(
                    'text-3xl leading-9 font-semibold tracking-tight tabular-nums',
                    produto.ativo ? corDeEntrada : 'text-muted-foreground',
                )}
            >
                {formatarCentavos(produto.precoCentavos)}
            </span>
            <VendasDoMes produto={produto} fatia={fatia} />
            {aoVerVendas !== undefined && (
                <Button
                    variant="outline"
                    size="sm"
                    className="self-start"
                    onClick={aoVerVendas}
                >
                    <ReceiptText />
                    Vendas
                </Button>
            )}
            <EstoqueDoProduto produto={produto} podeGerenciar={podeGerenciar} />
        </article>
    );
}
