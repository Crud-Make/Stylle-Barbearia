import { ShoppingCart } from 'lucide-react';
import InputError from '@/components/input-error';
import ItemDoCarrinho from '@/components/loja/item-do-carrinho';
import type { ItemNoCarrinho } from '@/lib/carrinho';
import { mudarComissao, mudarQuantidade } from '@/lib/carrinho';

/** O carrinho da venda: itens com quantidade e comissão; vazio, pede para tocar num produto. */
export default function Carrinho({
    itens,
    aoMudar,
    erros,
}: {
    itens: ItemNoCarrinho[];
    aoMudar: (itens: ItemNoCarrinho[]) => void;
    erros: Record<string, string | undefined>;
}) {
    return (
        <div className="grid gap-2">
            <span className="flex items-center gap-2 text-sm font-medium">
                <ShoppingCart className="size-4" />
                Carrinho
            </span>
            {itens.length === 0 ? (
                <p className="text-muted-foreground rounded-lg border border-dashed px-3 py-4 text-center text-sm">
                    Toque num produto para pôr no carrinho.
                </p>
            ) : (
                <ul className="divide-y rounded-lg border">
                    {itens.map((item, i) => (
                        <ItemDoCarrinho
                            key={item.produto.id}
                            item={item}
                            indice={i}
                            erro={
                                erros[`itens.${i}.comissao_percentual`] ??
                                erros[`itens.${i}.quantidade`]
                            }
                            aoMudarQuantidade={(delta) =>
                                aoMudar(
                                    mudarQuantidade(
                                        itens,
                                        item.produto.id,
                                        delta,
                                    ),
                                )
                            }
                            aoMudarComissao={(comissao) =>
                                aoMudar(
                                    mudarComissao(
                                        itens,
                                        item.produto.id,
                                        comissao,
                                    ),
                                )
                            }
                        />
                    ))}
                </ul>
            )}
            <InputError message={erros.itens} />
        </div>
    );
}
