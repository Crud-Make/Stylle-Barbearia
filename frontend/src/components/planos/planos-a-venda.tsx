import CriarPlano from '@/components/planos/criar-plano';
import EditarPlano from '@/components/planos/editar-plano';
import { formatarCentavos } from '@/lib/formato';
import { temaDoPlano } from '@/lib/tema-do-plano';
import { cn } from '@/lib/utils';
import type { PlanoAVendaData } from '@/types';

/** Um plano à venda: faixa e nome na cor dele, preço, prazo, atendimentos e o valor de cada um. */
function CartaoDoPlanoAVenda({ plano }: { plano: PlanoAVendaData }) {
    const tema = temaDoPlano(plano.nome);
    const cada = Math.round(
        plano.precoCentavos / Math.max(1, plano.atendimentos),
    );

    return (
        <li className="relative flex min-h-64 flex-col gap-4 overflow-hidden rounded-[22px] border border-[#2A2519] bg-[#15130F] p-6">
            <span className={cn('absolute inset-x-0 top-0 h-1', tema.solido)} />
            <span
                className={cn(
                    'inline-flex items-center gap-2 text-xs font-extrabold tracking-[0.22em] uppercase',
                    tema.texto,
                )}
            >
                <span className={cn('size-2 rounded-full', tema.solido)} />
                {plano.nome}
            </span>
            <span className="flex items-baseline gap-1.5">
                <span className="text-4xl font-extrabold tracking-tight tabular-nums">
                    {formatarCentavos(plano.precoCentavos)}
                </span>
                <span className="text-sm text-[#A8A08D]">
                    / {plano.validadeDias} dias
                </span>
            </span>
            <div className="grid grid-cols-2 gap-2.5">
                <span className="flex flex-col rounded-[14px] bg-[#1D1A14] px-3.5 py-3">
                    <span className="text-xs text-[#A8A08D]">Atendimentos</span>
                    <span className="text-xl font-extrabold">
                        {plano.atendimentos}
                    </span>
                </span>
                <span className="flex flex-col rounded-[14px] bg-[#1D1A14] px-3.5 py-3">
                    <span className="text-xs text-[#A8A08D]">
                        Cada atendimento
                    </span>
                    <span className={cn('text-xl font-extrabold', tema.texto)}>
                        {formatarCentavos(cada)}
                    </span>
                </span>
            </div>
            <div className="mt-auto">
                <EditarPlano plano={plano} />
            </div>
        </li>
    );
}

/** Os planos à venda em cartões premium: preço, prazo, atendimentos e quanto vale cada um; o dono cria e edita. */
export default function PlanosAVenda({
    planos,
}: {
    planos: PlanoAVendaData[];
}) {
    return (
        <section className="flex flex-col gap-4">
            <div className="flex flex-wrap items-baseline justify-between gap-3">
                <h2 className="font-display text-[22px] font-semibold tracking-wide">
                    Planos à venda
                </h2>
                <div className="flex flex-wrap items-center gap-3">
                    <span className="text-sm text-[#A8A08D]">
                        Cada vinda gasta 1 atendimento — cabelo, barba ou os
                        dois
                    </span>
                    <CriarPlano />
                </div>
            </div>
            <ul className="grid gap-4 md:grid-cols-3">
                {planos.map((plano) => (
                    <CartaoDoPlanoAVenda key={plano.id} plano={plano} />
                ))}
            </ul>
        </section>
    );
}
