import { Badge } from '@/components/ui/badge';
import { corDeEntrada } from '@/lib/cores';
import { emojiDaForma } from '@/lib/emojis';
import { formatarCentavos, nomesDeFormaPagamento } from '@/lib/formato';
import type { AtendimentoDoCaixaData, FormaPagamento } from '@/types';

/** Nome da forma de pagamento; atendimento sem forma é corte de plano. */
export function FormaDoAtendimento({ forma }: { forma: string | null }) {
    return forma === null ? (
        <Badge variant="outline">🎟️ Plano</Badge>
    ) : (
        <Badge variant="secondary">
            {emojiDaForma[forma as FormaPagamento]}{' '}
            {nomesDeFormaPagamento[forma as FormaPagamento] ?? forma}
        </Badge>
    );
}

/** Atendimento de hoje em cartão, para a lista no celular. */
export default function CartaoDeAtendimento({
    atendimento,
}: {
    atendimento: AtendimentoDoCaixaData;
}) {
    return (
        <li className="bg-card flex flex-col gap-2 rounded-xl border p-4 shadow-sm">
            <div className="flex items-baseline justify-between gap-3">
                <span className="font-semibold">
                    <span className="text-muted-foreground tabular-nums">
                        {atendimento.hora ?? '—'}
                    </span>{' '}
                    · {atendimento.barbeiro}
                </span>
                <span className={`font-semibold tabular-nums ${corDeEntrada}`}>
                    {formatarCentavos(atendimento.valorCentavos)}
                </span>
            </div>
            <p className="text-sm">
                {atendimento.servicos}
                {atendimento.corte && ` · 💈 ${atendimento.corte}`}
            </p>
            <div className="text-muted-foreground flex flex-wrap items-center gap-2 text-sm">
                <FormaDoAtendimento forma={atendimento.formaPagamento} />
                <span>{atendimento.cliente}</span>
                {atendimento.caixinhaCentavos > 0 && (
                    <span className="tabular-nums">
                        · caixinha{' '}
                        {formatarCentavos(atendimento.caixinhaCentavos)}
                    </span>
                )}
            </div>
        </li>
    );
}
