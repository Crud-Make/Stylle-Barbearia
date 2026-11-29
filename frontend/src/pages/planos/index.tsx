import { Head } from '@inertiajs/react';
import PlanoController from '@/actions/App/Http/Controllers/Planos/PlanoController';
import NumerosDosPlanos from '@/components/planos/numeros-dos-planos';
import ListaDePlanos from '@/components/planos/lista-de-planos';
import PlanosAVenda from '@/components/planos/planos-a-venda';
import RegistrarNoPlano from '@/components/planos/registrar-no-plano';
import { useMarca } from '@/hooks/use-marca';
import type {
    ClienteDoPlanoData,
    ComboData,
    OpcoesDoPlanoData,
    PlanoAVendaData,
} from '@/types';

/**
 * Planos: cada cliente com os quadradinhos das vindas (atendimento 1, 2, 3, 4) e o reloginho dos
 * dias que faltam. Com o caixa de hoje aberto, registra cliente no plano e marca a vinda.
 */
export default function Planos({
    planos,
    caixaId,
    combos,
    opcoes,
    planosAVenda,
}: {
    planos: ClienteDoPlanoData[];
    hoje: string;
    caixaId: string | null;
    combos: ComboData[];
    opcoes: OpcoesDoPlanoData | null;
    planosAVenda: PlanoAVendaData[] | null;
}) {
    const marca = useMarca();

    return (
        <>
            <Head title="Planos" />

            <div className="min-h-full rounded-none bg-[#0C0B09] px-4 py-8 text-[#F3EEE2] md:rounded-2xl md:px-8 md:py-10">
                <div className="mx-auto flex w-full max-w-6xl flex-col gap-10">
                    <header className="flex flex-wrap items-end justify-between gap-6 border-b border-[#2A2519] pb-7">
                        <div className="flex flex-col gap-2.5">
                            <span className="text-xs font-bold tracking-[0.28em] text-[#D4AF5A] uppercase">
                                Clube {marca.nome}
                            </span>
                            <h1 className="font-display text-5xl leading-none font-semibold tracking-wide">
                                Planos
                            </h1>
                            <p className="max-w-lg text-[15px] text-[#A8A08D]">
                                Quem é do plano, quantos atendimentos restam e
                                quanto tempo falta para vencer.
                            </p>
                        </div>
                        {caixaId !== null && opcoes !== null && (
                            <RegistrarNoPlano
                                caixaId={caixaId}
                                combos={combos}
                                opcoes={opcoes}
                            />
                        )}
                    </header>

                    {caixaId === null && (
                        <p className="rounded-2xl border border-[#4A3E22] bg-[#D4AF5A]/10 px-5 py-4 text-sm text-[#E9CB82]">
                            Para registrar cliente no plano ou marcar uma vinda,
                            abra o caixa de hoje: é nele que tudo entra.
                        </p>
                    )}

                    {planosAVenda !== null && (
                        <PlanosAVenda planos={planosAVenda} />
                    )}

                    <NumerosDosPlanos planos={planos} />

                    <ListaDePlanos
                        planos={planos}
                        caixaId={caixaId}
                        barbeiros={opcoes?.barbeiros ?? []}
                    />
                </div>
            </div>
        </>
    );
}

Planos.layout = {
    breadcrumbs: [{ title: 'Planos', href: PlanoController.index() }],
};
