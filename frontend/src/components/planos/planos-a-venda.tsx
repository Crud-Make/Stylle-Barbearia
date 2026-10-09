import EditarPlano from '@/components/planos/editar-plano';
import SeloDoPlano from '@/components/planos/selo-do-plano';
import { formatarCentavos } from '@/lib/formato';
import type { PlanoAVendaData } from '@/types';

/** Os planos à venda com preço, atendimentos, valor de cada atendimento e prazo; o dono edita. */
export default function PlanosAVenda({
    planos,
}: {
    planos: PlanoAVendaData[];
}) {
    return (
        <section className="grid gap-3">
            <h2 className="font-semibold">Planos à venda</h2>
            <ul className="grid gap-3 sm:grid-cols-3">
                {planos.map((plano) => (
                    <li
                        key={plano.id}
                        className="bg-card flex flex-col gap-2 rounded-xl border p-4"
                    >
                        <SeloDoPlano plano={plano.nome} />
                        <span className="text-2xl font-semibold tabular-nums">
                            {formatarCentavos(plano.precoCentavos)}
                        </span>
                        <span className="text-muted-foreground text-sm">
                            {plano.atendimentos}{' '}
                            {plano.atendimentos === 1
                                ? 'atendimento'
                                : 'atendimentos'}{' '}
                            ·{' '}
                            {formatarCentavos(
                                Math.round(
                                    plano.precoCentavos /
                                        Math.max(1, plano.atendimentos),
                                ),
                            )}{' '}
                            cada · {plano.validadeDias} dias
                        </span>
                        <EditarPlano plano={plano} />
                    </li>
                ))}
            </ul>
        </section>
    );
}
