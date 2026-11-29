import { formatarCentavos, formatarData } from '@/lib/formato';
import type { ProdutoVendidoData } from '@/types';

/**
 * Os produtos que o barbeiro vendeu no mês; clicar num produto abre cada venda com o cliente. O valor
 * só aparece para quem pode ver o faturamento.
 */
export default function ProdutosVendidos({
    produtos,
}: {
    produtos: ProdutoVendidoData[];
}) {
    return (
        <div className="flex flex-col gap-3">
            <h3 className="font-semibold">🧴 Produtos vendidos no mês</h3>
            {produtos.length === 0 ? (
                <p className="text-muted-foreground text-sm">
                    Nenhum produto vendido no mês.
                </p>
            ) : (
                <ul className="bg-card divide-y rounded-xl border shadow-sm">
                    {produtos.map((produto) => (
                        <li key={produto.produto}>
                            <details>
                                <summary className="flex cursor-pointer items-center justify-between gap-4 p-4">
                                    <span>{produto.produto}</span>
                                    <span className="text-muted-foreground text-sm tabular-nums">
                                        {produto.quantidade} un.
                                        {produto.totalCentavos !== null &&
                                            ` · ${formatarCentavos(produto.totalCentavos)}`}
                                    </span>
                                </summary>
                                <ul className="divide-y border-t text-sm">
                                    {produto.vendas.map((venda, indice) => (
                                        <li
                                            key={indice}
                                            className="flex items-center justify-between gap-4 px-4 py-2"
                                        >
                                            <span>
                                                {formatarData(venda.data)} ·{' '}
                                                {venda.cliente ??
                                                    'Sem cadastro'}
                                            </span>
                                            <span className="text-muted-foreground tabular-nums">
                                                {venda.quantidade} un.
                                                {venda.totalCentavos !== null &&
                                                    ` · ${formatarCentavos(venda.totalCentavos)}`}
                                            </span>
                                        </li>
                                    ))}
                                </ul>
                            </details>
                        </li>
                    ))}
                </ul>
            )}
        </div>
    );
}
