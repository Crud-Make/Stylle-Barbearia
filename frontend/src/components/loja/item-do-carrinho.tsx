import { Minus, Plus } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import type { ItemNoCarrinho } from '@/lib/carrinho';
import { comissaoDoItem, valorDoItem } from '@/lib/carrinho';
import { formatarCentavos } from '@/lib/formato';

/** Linha do carrinho: quantidade (− / +), comissão ajustável e os valores; manda os campos do item. */
export default function ItemDoCarrinho({
    item,
    indice,
    erro,
    aoMudarQuantidade,
    aoMudarComissao,
}: {
    item: ItemNoCarrinho;
    indice: number;
    erro?: string;
    aoMudarQuantidade: (delta: number) => void;
    aoMudarComissao: (comissao: string) => void;
}) {
    const campo = (nome: string) => `itens[${indice}][${nome}]`;

    return (
        <li className="grid gap-2 px-3 py-3">
            <input
                type="hidden"
                name={campo('produto_id')}
                value={item.produto.id}
            />
            <input
                type="hidden"
                name={campo('quantidade')}
                value={item.quantidade}
            />
            <div className="flex items-center justify-between gap-3">
                <span className="font-medium">{item.produto.nome}</span>
                <span className="font-semibold tabular-nums">
                    {formatarCentavos(valorDoItem(item))}
                </span>
            </div>
            <div className="flex flex-wrap items-center justify-between gap-3">
                <div className="flex items-center gap-2">
                    <Button
                        type="button"
                        variant="outline"
                        size="icon"
                        className="size-8"
                        onClick={() => aoMudarQuantidade(-1)}
                        aria-label={`Tirar um ${item.produto.nome}`}
                    >
                        <Minus />
                    </Button>
                    <span className="w-6 text-center tabular-nums">
                        {item.quantidade}
                    </span>
                    <Button
                        type="button"
                        variant="outline"
                        size="icon"
                        className="size-8"
                        onClick={() => aoMudarQuantidade(1)}
                        aria-label={`Mais um ${item.produto.nome}`}
                    >
                        <Plus />
                    </Button>
                </div>
                <label className="text-muted-foreground flex items-center gap-2 text-sm">
                    Comissão
                    <Input
                        name={campo('comissao_percentual')}
                        value={item.comissao}
                        onChange={(e) => aoMudarComissao(e.target.value)}
                        inputMode="decimal"
                        placeholder="0"
                        className="h-8 w-16 text-right tabular-nums"
                        aria-invalid={erro !== undefined}
                    />
                    % = {formatarCentavos(comissaoDoItem(item))}
                </label>
            </div>
            {erro !== undefined && (
                <p className="text-destructive text-sm">{erro}</p>
            )}
        </li>
    );
}
