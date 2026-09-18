import { Head } from '@inertiajs/react';
import LojaController from '@/actions/App/Http/Controllers/Loja/LojaController';
import { Cabecalho, Tabela, Vazia } from '@/components/cadastros/tabela';
import CabecalhoDaLoja from '@/components/loja/cabecalho-da-loja';
import LinhaDeProduto from '@/components/loja/linha-de-produto';
import type { ProdutoDaLojaData } from '@/types';

/** Stally's Shop: produtos da loja, com o que cada um vendeu no mês. Vender é no caixa. */
export default function Loja({
    produtos,
    podeGerenciar,
}: {
    produtos: ProdutoDaLojaData[];
    podeGerenciar: boolean;
}) {
    const colunas = [
        'Produto',
        'Preço',
        'Comissão',
        'Vendidos no mês',
        'Situação',
        ...(podeGerenciar ? [''] : []),
    ];

    return (
        <>
            <Head title="Stally's Shop" />

            <div className="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
                <CabecalhoDaLoja podeGerenciar={podeGerenciar} />

                <Tabela>
                    <Cabecalho colunas={colunas} />
                    <tbody>
                        {produtos.length === 0 && (
                            <Vazia
                                colunas={colunas.length}
                                texto="Nenhum produto na loja."
                            />
                        )}
                        {produtos.map((produto) => (
                            <LinhaDeProduto
                                key={produto.id}
                                produto={produto}
                                podeGerenciar={podeGerenciar}
                            />
                        ))}
                    </tbody>
                </Tabela>
            </div>
        </>
    );
}

Loja.layout = {
    breadcrumbs: [{ title: 'Loja', href: LojaController.index() }],
};
