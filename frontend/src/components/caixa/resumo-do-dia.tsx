import CartaoDeIndicador from '@/components/painel/cartao-de-indicador';
import { corDeEntrada, corDeSaida } from '@/lib/cores';
import { formatarCentavos } from '@/lib/formato';
import type { CaixaDoDiaData } from '@/types';

/** "40 pagos · 3 do plano · 🧒 2 infantis", só com as partes que existem. */
function detalheDosAtendimentos(
    pagos: number,
    doPlano: number,
    infantis: number,
): string {
    return [
        `${pagos} ${pagos === 1 ? 'pago' : 'pagos'}`,
        doPlano > 0 && `${doPlano} do plano`,
        infantis > 0 &&
            `🧒 ${infantis} ${infantis === 1 ? 'infantil' : 'infantis'}`,
    ]
        .filter(Boolean)
        .join(' · ');
}

/** Faturamento, ticket médio, saídas e número de atendimentos do dia. */
export default function ResumoDoDia({
    caixa,
    infantis,
}: {
    caixa: CaixaDoDiaData;
    infantis: number;
}) {
    const saidas = caixa.saidas.length;
    const pagos = caixa.atendimentos - caixa.atendimentosDePlano;

    return (
        <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <CartaoDeIndicador
                rotulo="💵 Faturamento"
                tom="entrada"
                valor={
                    <span className={corDeEntrada}>
                        {formatarCentavos(caixa.faturamentoCentavos)}
                    </span>
                }
                detalhe="Serviços (com a parte do plano) e vendas, sem caixinha"
            />
            <CartaoDeIndicador
                rotulo="🎟️ Ticket médio"
                valor={
                    caixa.ticketMedioCentavos === null
                        ? '—'
                        : formatarCentavos(caixa.ticketMedioCentavos)
                }
                detalhe="Por atendimento, com a parte do plano"
            />
            <CartaoDeIndicador
                rotulo="💸 Saídas"
                tom={caixa.totalSaidasCentavos > 0 ? 'saida' : undefined}
                valor={
                    <span
                        className={
                            caixa.totalSaidasCentavos > 0
                                ? corDeSaida
                                : undefined
                        }
                    >
                        {caixa.totalSaidasCentavos > 0 && '− '}
                        {formatarCentavos(caixa.totalSaidasCentavos)}
                    </span>
                }
                detalhe={`${saidas} ${saidas === 1 ? 'saída registrada' : 'saídas registradas'}`}
            />
            <CartaoDeIndicador
                rotulo="✂️ Atendimentos"
                valor={caixa.atendimentos}
                detalhe={detalheDosAtendimentos(
                    pagos,
                    caixa.atendimentosDePlano,
                    infantis,
                )}
                destaque
            />
        </div>
    );
}
