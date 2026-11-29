import { Head } from '@inertiajs/react';
import LojaController from '@/actions/App/Http/Controllers/Loja/LojaController';
import CartaoDeProduto from '@/components/loja/cartao-de-produto';
import DialogoDeVendasDoProduto from '@/components/loja/dialogo-de-vendas-do-produto';
import MovimentosDaLoja from '@/components/loja/movimentos-da-loja';
import NumerosDaLoja from '@/components/loja/numeros-da-loja';
import VitrineDaLoja from '@/components/loja/vitrine-da-loja';
import { useMarca } from '@/hooks/use-marca';
import { useVendasDoProduto } from '@/hooks/use-vendas-do-produto';
import type {
    MovimentoDaLojaData,
    ProdutoDaLojaData,
    VendasDoProdutoData,
} from '@/types';

/**
 * A loja da barbearia: a vitrine dos produtos, com o que cada um vendeu no mês. Vender é no caixa. O dono
 * abre as vendas de cada produto num modal (prop opcional `vendasDoProduto`).
 */
export default function Loja({
    produtos,
    movimentos,
    podeGerenciar,
    vendasDoProduto,
}: {
    produtos: ProdutoDaLojaData[];
    movimentos: MovimentoDaLojaData[];
    podeGerenciar: boolean;
    vendasDoProduto?: VendasDoProdutoData | null;
}) {
    const maisVendido = Math.max(0, ...produtos.map((p) => p.vendidosNoMes));
    const modal = useVendasDoProduto();
    const marca = useMarca();
    const aberto = produtos.find((p) => p.id === modal.produtoId) ?? null;
    const vendas =
        vendasDoProduto?.produtoId === modal.produtoId ? vendasDoProduto : null;

    return (
        <>
            <Head title={`${marca.nome} Shop`} />

            <div className="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
                <VitrineDaLoja podeGerenciar={podeGerenciar} />

                {produtos.length === 0 ? (
                    <p className="text-muted-foreground rounded-xl border border-dashed p-10 text-center text-sm">
                        Nenhum produto na loja ainda.
                    </p>
                ) : (
                    <>
                        <NumerosDaLoja produtos={produtos} />
                        <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            {produtos.map((produto) => (
                                <CartaoDeProduto
                                    key={produto.id}
                                    produto={produto}
                                    maisVendido={maisVendido}
                                    podeGerenciar={podeGerenciar}
                                    aoVerVendas={
                                        podeGerenciar
                                            ? () => modal.abrir(produto.id)
                                            : undefined
                                    }
                                />
                            ))}
                        </div>
                        <MovimentosDaLoja movimentos={movimentos} />
                        <DialogoDeVendasDoProduto
                            nome={aberto?.nome ?? null}
                            vendas={vendas ?? null}
                            carregando={modal.carregando}
                            aoFechar={modal.fechar}
                            aoTrocarMes={modal.trocarMes}
                        />
                    </>
                )}
            </div>
        </>
    );
}

Loja.layout = {
    breadcrumbs: [{ title: 'Loja', href: LojaController.index() }],
};
