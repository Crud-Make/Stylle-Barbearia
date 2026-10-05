import { emojiDaForma } from '@/lib/emojis';
import { formatarCentavos, nomesDeFormaPagamento } from '@/lib/formato';
import { diaEMes } from '@/lib/graficos';
import type { MeuAtendimentoData } from '@/types';

/** Forma de pagamento com emoji; sem forma, é corte do plano. */
function forma(atendimento: MeuAtendimentoData): string {
    return atendimento.formaPagamento === null
        ? '🎟️ Plano'
        : `${emojiDaForma[atendimento.formaPagamento]} ${nomesDeFormaPagamento[atendimento.formaPagamento]}`;
}

function Linha({ atendimento }: { atendimento: MeuAtendimentoData }) {
    return (
        <li className="flex items-start justify-between gap-3 py-3">
            <div className="flex min-w-0 flex-col gap-0.5">
                <span className="truncate font-medium">
                    {atendimento.cliente ?? 'Sem cadastro'}
                    {atendimento.infantil && ' 🧒'}
                </span>
                <span className="text-muted-foreground text-sm">
                    {diaEMes(atendimento.data)}
                    {atendimento.hora !== null && ` às ${atendimento.hora}`}
                    {atendimento.servicos.length > 0 &&
                        ` · ${atendimento.servicos.join(' + ')}`}
                </span>
            </div>
            <div className="flex shrink-0 flex-col items-end gap-0.5 text-right">
                <span className="font-semibold tabular-nums">
                    {formatarCentavos(atendimento.valorCentavos)}
                </span>
                <span className="text-muted-foreground text-xs">
                    {forma(atendimento)}
                    {atendimento.caixinhaCentavos > 0 &&
                        ` · 🤝 ${formatarCentavos(atendimento.caixinhaCentavos)}`}
                </span>
            </div>
        </li>
    );
}

/** Os atendimentos do período, do mais novo para o mais antigo. */
export default function MeusAtendimentos({
    atendimentos,
}: {
    atendimentos: MeuAtendimentoData[];
}) {
    return (
        <section className="bg-card flex flex-col rounded-xl border p-6 shadow-sm">
            <h2 className="font-semibold">Meus atendimentos</h2>
            {atendimentos.length === 0 ? (
                <p className="text-muted-foreground mt-2 text-sm">
                    Nenhum atendimento neste período.
                </p>
            ) : (
                <ul className="divide-y">
                    {atendimentos.map((atendimento) => (
                        <Linha key={atendimento.id} atendimento={atendimento} />
                    ))}
                </ul>
            )}
        </section>
    );
}
