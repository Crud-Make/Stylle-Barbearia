import AlterarAtendimento from '@/components/caixa/alterar-atendimento';
import ApagarAtendimento from '@/components/caixa/apagar-atendimento';
import type { EdicaoDoCaixa } from '@/components/caixa/alterar-atendimento';
import { Badge } from '@/components/ui/badge';
import { corDeEntrada } from '@/lib/cores';
import { emojiDaForma } from '@/lib/emojis';
import { valorComPlano } from '@/lib/combo';
import { formatarCentavos, nomesDeFormaPagamento } from '@/lib/formato';
import type { AtendimentoDoCaixaData, FormaPagamento } from '@/types';

/** Nome da forma de pagamento; atendimento sem forma é corte do plano. Com plano e resto pago, as duas. */
export function FormaDoAtendimento({
    forma,
    doCombo = false,
}: {
    forma: string | null;
    doCombo?: boolean;
}) {
    if (forma === null) {
        return <Badge className="bg-amber-500 text-white">💎 Plano</Badge>;
    }

    return (
        <span className="inline-flex gap-1">
            {doCombo && (
                <Badge className="bg-amber-500 text-white">💎 Plano</Badge>
            )}
            <Badge variant="secondary">
                {emojiDaForma[forma as FormaPagamento]}{' '}
                {nomesDeFormaPagamento[forma as FormaPagamento] ?? forma}
            </Badge>
        </span>
    );
}

/** "✏️ alterado por Ariele às 10:40", quando o lançamento foi corrigido. */
export function QuemAlterou({
    atendimento,
}: {
    atendimento: AtendimentoDoCaixaData;
}) {
    if (atendimento.alteradoEm === null) {
        return null;
    }

    return (
        <span className="text-muted-foreground text-xs">
            ✏️ alterado
            {atendimento.alteradoPor &&
                ` por ${atendimento.alteradoPor}`} às{' '}
            {atendimento.alteradoEm}
        </span>
    );
}

/** Atendimento de hoje em cartão, para a lista no celular; com o caixa aberto, a canetinha corrige. */
export default function CartaoDeAtendimento({
    atendimento,
    edicao,
}: {
    atendimento: AtendimentoDoCaixaData;
    edicao: EdicaoDoCaixa | null;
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
                <span className="flex items-center gap-1">
                    <span
                        className={`font-semibold tabular-nums ${corDeEntrada}`}
                    >
                        {formatarCentavos(valorComPlano(atendimento))}
                    </span>
                    {edicao !== null &&
                        atendimento.formaPagamento !== null &&
                        !atendimento.doCombo && (
                            <>
                                <AlterarAtendimento
                                    atendimento={atendimento}
                                    edicao={edicao}
                                />
                                <ApagarAtendimento
                                    caixaId={edicao.caixaId}
                                    atendimento={atendimento}
                                />
                            </>
                        )}
                </span>
            </div>
            <p className="text-sm">
                {atendimento.servicos}
                {atendimento.corte && ` · 💈 ${atendimento.corte}`}
                {atendimento.infantil && ' · 🧒 infantil'}
            </p>
            <div className="text-muted-foreground flex flex-wrap items-center gap-2 text-sm">
                <FormaDoAtendimento
                    forma={atendimento.formaPagamento}
                    doCombo={atendimento.doCombo}
                />
                <span>{atendimento.cliente}</span>
                {atendimento.caixinhaCentavos > 0 && (
                    <span className="tabular-nums">
                        · caixinha{' '}
                        {formatarCentavos(atendimento.caixinhaCentavos)}
                    </span>
                )}
            </div>
            <QuemAlterou atendimento={atendimento} />
        </li>
    );
}
