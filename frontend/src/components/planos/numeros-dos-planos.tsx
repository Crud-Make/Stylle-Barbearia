import { cn } from '@/lib/utils';
import type { ClienteDoPlanoData } from '@/types';

/** Os três números da aba: clientes no plano, quem vence em 7 dias e as vindas marcadas. */
export default function NumerosDosPlanos({
    planos,
}: {
    planos: ClienteDoPlanoData[];
}) {
    const vencendo = planos.filter(
        (p) => p.diasRestantes !== null && p.diasRestantes <= 7,
    ).length;
    const vindas = planos.reduce(
        (soma, p) => soma + p.linhas.reduce((s, l) => s + l.usos.length, 0),
        0,
    );
    const numeros = [
        {
            rotulo: 'Clientes no plano',
            valor: planos.length,
            detalhe: 'com plano dentro do prazo',
            cor: 'text-[#F3EEE2]',
        },
        {
            rotulo: 'Vencem em 7 dias',
            valor: vencendo,
            detalhe: 'hora de oferecer a renovação',
            cor: vencendo > 0 ? 'text-[#F0A86F]' : 'text-[#F3EEE2]',
        },
        {
            rotulo: 'Vindas marcadas',
            valor: vindas,
            detalhe: 'atendimentos usados',
            cor: 'text-[#D4AF5A]',
        },
    ];

    return (
        <section className="grid gap-3.5 sm:grid-cols-3">
            {numeros.map((n) => (
                <div
                    key={n.rotulo}
                    className="flex flex-col gap-1.5 rounded-[18px] border border-[#2A2519] bg-gradient-to-b from-[#17150F] to-[#121009] px-5 py-5"
                >
                    <span className="text-xs font-bold tracking-[0.16em] text-[#A8A08D] uppercase">
                        {n.rotulo}
                    </span>
                    <span
                        className={cn(
                            'font-display text-4xl font-bold tabular-nums',
                            n.cor,
                        )}
                    >
                        {n.valor}
                    </span>
                    <span className="text-sm text-[#A8A08D]">{n.detalhe}</span>
                </div>
            ))}
        </section>
    );
}
