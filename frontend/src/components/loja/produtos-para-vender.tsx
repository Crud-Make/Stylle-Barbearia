import { formatarCentavos } from '@/lib/formato';
import type { ProdutoDaLojaData } from '@/types';

/** Produtos da loja em botões grandes: tocar põe no carrinho (de novo, soma uma unidade). */
export default function ProdutosParaVender({
    produtos,
    aoAdicionar,
}: {
    produtos: ProdutoDaLojaData[];
    aoAdicionar: (produto: ProdutoDaLojaData) => void;
}) {
    return (
        <div className="grid grid-cols-2 gap-2 sm:grid-cols-3">
            {produtos.map((produto) => (
                <button
                    key={produto.id}
                    type="button"
                    onClick={() => aoAdicionar(produto)}
                    className="hover:bg-accent focus-visible:ring-ring/50 flex flex-col items-start rounded-lg border px-3 py-2.5 text-left outline-none focus-visible:ring-[3px]"
                >
                    <span className="text-sm font-medium">{produto.nome}</span>
                    <span className="text-muted-foreground text-sm tabular-nums">
                        {formatarCentavos(produto.precoCentavos)}
                    </span>
                </button>
            ))}
        </div>
    );
}
