import { Head } from '@inertiajs/react';
import ExpositorController from '@/actions/App/Http/Controllers/Expositor/ExpositorController';
import CartaoDeBebida from '@/components/expositor/cartao-de-bebida';
import ReporExpositor from '@/components/expositor/repor-expositor';
import UltimasMovimentacoes from '@/components/expositor/ultimas-movimentacoes';
import Heading from '@/components/heading';
import CartaoDeIndicador from '@/components/painel/cartao-de-indicador';
import type { SituacaoDoExpositorData } from '@/types';

/** Expositor (geladeira de bebidas): estoque de cada bebida, reposição, ajuste e últimas movimentações. */
export default function Expositor({
    expositor,
    podeRepor,
    podeAjustar,
}: {
    expositor: SituacaoDoExpositorData;
    podeRepor: boolean;
    podeAjustar: boolean;
}) {
    const { bebidas, precisamDeReposicao } = expositor;

    return (
        <>
            <Head title="Expositor" />

            <div className="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
                <div className="flex flex-wrap items-start justify-between gap-4 [&>header]:mb-0">
                    <Heading
                        title="Expositor"
                        description="Bebidas da geladeira: o que tem, o que falta e o que mudou."
                    />
                    {podeRepor && bebidas.length > 0 && (
                        <ReporExpositor bebidas={bebidas} />
                    )}
                </div>

                <div className="grid grid-cols-2 gap-4">
                    <CartaoDeIndicador
                        rotulo="Itens no expositor"
                        valor={expositor.totalDeItens}
                        detalhe={`${bebidas.length} ${bebidas.length === 1 ? 'bebida' : 'bebidas'}`}
                    />
                    <CartaoDeIndicador
                        rotulo="Precisam de reposição"
                        valor={precisamDeReposicao}
                        detalhe={
                            precisamDeReposicao === 0
                                ? 'Tudo abastecido'
                                : 'No mínimo ou abaixo'
                        }
                    />
                </div>

                {bebidas.length === 0 ? (
                    <p className="text-muted-foreground rounded-xl border px-4 py-8 text-center text-sm">
                        Nenhuma bebida ativa no expositor.
                    </p>
                ) : (
                    <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        {bebidas.map((bebida) => (
                            <CartaoDeBebida
                                key={bebida.id}
                                bebida={bebida}
                                podeAjustar={podeAjustar}
                            />
                        ))}
                    </div>
                )}

                <UltimasMovimentacoes movimentos={expositor.movimentos} />
            </div>
        </>
    );
}

Expositor.layout = {
    breadcrumbs: [{ title: 'Expositor', href: ExpositorController.index() }],
};
