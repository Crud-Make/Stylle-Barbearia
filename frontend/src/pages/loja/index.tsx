import { Head } from '@inertiajs/react';
import LojaController from '@/actions/App/Http/Controllers/Loja/LojaController';
import CartaoDeProduto from '@/components/loja/cartao-de-produto';
import MovimentosDaLoja from '@/components/loja/movimentos-da-loja';
import NumerosDaLoja from '@/components/loja/numeros-da-loja';
import VitrineDaLoja from '@/components/loja/vitrine-da-loja';
import type { MovimentoDaLojaData, ProdutoDaLojaData } from '@/types';

/** Stally's Shop: a vitrine dos produtos, com o que cada um vendeu no mês. Vender é no caixa. */
export default function Loja({
    produtos,
    movimentos,
    podeGerenciar,
}: {
    produtos: ProdutoDaLojaData[];
    movimentos: MovimentoDaLojaData[];
    podeGerenciar: boolean;
}) {
    const maisVendido = Math.max(0, ...produtos.map((p) => p.vendidosNoMes));

    return (
        <>
            <Head title="Stally's Shop" />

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
                                />
                            ))}
                        </div>
                        <MovimentosDaLoja movimentos={movimentos} />
                    </>
                )}
            </div>
        </>
    );
}

Loja.layout = {
    breadcrumbs: [{ title: 'Loja', href: LojaController.index() }],
};
