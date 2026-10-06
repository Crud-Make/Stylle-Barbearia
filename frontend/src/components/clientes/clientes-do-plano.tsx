import AlterarPlano from '@/components/clientes/alterar-plano';
import type { AssinaturaAtivaData, OpcoesDoPlanoData } from '@/types';

function validade(plano: AssinaturaAtivaData): string {
    if (plano.validoAte === null) {
        return 'Vale até usar tudo';
    }

    const [ano, mes, dia] = plano.validoAte.split('-');

    return `Vale até ${dia}/${mes}/${ano}`;
}

/** Um cliente do plano: selo VIP, plano, quem vendeu, saldo de cada serviço e validade. */
function CartaoDoPlano({
    plano,
    opcoes,
}: {
    plano: AssinaturaAtivaData;
    opcoes: OpcoesDoPlanoData | null;
}) {
    return (
        <li className="flex flex-col gap-3 rounded-xl border p-4">
            <div className="flex items-start justify-between gap-3">
                <div className="flex min-w-0 flex-col gap-0.5">
                    <span className="flex items-center gap-2 font-semibold">
                        <span className="rounded-full bg-amber-500 px-2 py-0.5 text-xs font-bold text-white">
                            ⭐ VIP
                        </span>
                        <span className="truncate">{plano.cliente}</span>
                    </span>
                    <span className="text-muted-foreground text-sm">
                        {plano.plano}
                        {plano.vendedor !== null &&
                            ` · vendido por ${plano.vendedor}`}
                    </span>
                </div>
                {opcoes !== null && (
                    <AlterarPlano plano={plano} opcoes={opcoes} />
                )}
            </div>
            <div className="flex flex-wrap gap-2">
                {plano.saldos.map((saldo) => (
                    <span
                        key={saldo.servico}
                        className="bg-muted rounded-md px-2.5 py-1 text-sm tabular-nums"
                    >
                        {saldo.servico}:{' '}
                        <strong>
                            {saldo.restam} de {saldo.total}
                        </strong>
                    </span>
                ))}
            </div>
            <span className="text-muted-foreground text-xs">
                {validade(plano)}
                {plano.observacao !== null && ` · ${plano.observacao}`}
            </span>
        </li>
    );
}

/** Quem tem combo ou plano ativo, com o saldo de cada serviço e o "Alterar". */
export default function ClientesDoPlano({
    planos,
    opcoes,
}: {
    planos: AssinaturaAtivaData[];
    opcoes: OpcoesDoPlanoData | null;
}) {
    if (planos.length === 0) {
        return (
            <p className="text-muted-foreground rounded-xl border border-dashed p-10 text-center text-sm">
                Nenhum cliente com plano ativo. Para vender, use{' '}
                <strong>Vender combo</strong> no caixa.
            </p>
        );
    }

    return (
        <ul className="grid gap-3 md:grid-cols-2">
            {planos.map((plano) => (
                <CartaoDoPlano key={plano.id} plano={plano} opcoes={opcoes} />
            ))}
        </ul>
    );
}
