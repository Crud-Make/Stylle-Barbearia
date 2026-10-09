import { Head } from '@inertiajs/react';
import PlanoController from '@/actions/App/Http/Controllers/Planos/PlanoController';
import CartaoDeIndicador from '@/components/painel/cartao-de-indicador';
import ListaDePlanos from '@/components/planos/lista-de-planos';
import PlanosAVenda from '@/components/planos/planos-a-venda';
import RegistrarNoPlano from '@/components/planos/registrar-no-plano';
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
    const vencendo = planos.filter(
        (p) => p.diasRestantes !== null && p.diasRestantes <= 7,
    ).length;
    const vindas = planos.reduce(
        (soma, p) => soma + p.linhas.reduce((s, l) => s + l.usos.length, 0),
        0,
    );

    return (
        <>
            <Head title="Planos" />

            <div className="mx-auto flex w-full max-w-5xl flex-col gap-6 p-4 md:p-6">
                <div className="flex flex-wrap items-center justify-between gap-3">
                    <h1 className="text-xl font-semibold">🎟️ Planos</h1>
                    {caixaId !== null && opcoes !== null && (
                        <RegistrarNoPlano
                            caixaId={caixaId}
                            combos={combos}
                            opcoes={opcoes}
                        />
                    )}
                </div>
                <div className="grid gap-4 sm:grid-cols-3">
                    <CartaoDeIndicador
                        rotulo="🎟️ Clientes no plano"
                        valor={planos.length}
                    />
                    <CartaoDeIndicador
                        rotulo="⏳ Vencem em 7 dias"
                        tom={vencendo > 0 ? 'saida' : undefined}
                        valor={vencendo}
                    />
                    <CartaoDeIndicador
                        rotulo="✂️ Vindas marcadas"
                        tom="entrada"
                        valor={vindas}
                    />
                </div>

                {caixaId === null && (
                    <p className="rounded-lg border border-amber-500/50 bg-amber-50 px-4 py-3 text-sm dark:bg-amber-950/40">
                        Para registrar cliente no plano ou marcar uma vinda,
                        abra o caixa de hoje: é nele que tudo entra.
                    </p>
                )}

                {planosAVenda !== null && (
                    <PlanosAVenda planos={planosAVenda} />
                )}

                <ListaDePlanos
                    planos={planos}
                    caixaId={caixaId}
                    barbeiros={opcoes?.barbeiros ?? []}
                />
            </div>
        </>
    );
}

Planos.layout = {
    breadcrumbs: [{ title: 'Planos', href: PlanoController.index() }],
};
