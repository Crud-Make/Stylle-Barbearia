import CartaoDeIndicador from '@/components/painel/cartao-de-indicador';
import { formatarCentavos } from '@/lib/formato';
import type { CaixaDoDiaData } from '@/types';

/**
 * Faturamento, ticket médio, saídas e lucro do dia. Lucro e comissões chegam nulos para quem
 * não é dono; aí o último cartão mostra o saldo (entradas menos saídas).
 */
export default function ResumoDoDia({ caixa }: { caixa: CaixaDoDiaData }) {
    const saidas = caixa.saidas.length;
    const pagos = caixa.atendimentos - caixa.atendimentosDePlano;
    const lucro = caixa.lucroCentavos;

    return (
        <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <CartaoDeIndicador
                rotulo="Faturamento"
                valor={formatarCentavos(caixa.faturamentoCentavos)}
                detalhe="Serviços e vendas, sem caixinha"
            />
            <CartaoDeIndicador
                rotulo="Ticket médio"
                valor={
                    caixa.ticketMedioCentavos === null
                        ? '—'
                        : formatarCentavos(caixa.ticketMedioCentavos)
                }
                detalhe={`${pagos} ${pagos === 1 ? 'atendimento pago' : 'atendimentos pagos'}`}
            />
            <CartaoDeIndicador
                rotulo="Saídas"
                valor={formatarCentavos(caixa.totalSaidasCentavos)}
                detalhe={`${saidas} ${saidas === 1 ? 'saída registrada' : 'saídas registradas'}`}
            />
            {lucro === null ? (
                <CartaoDeIndicador
                    rotulo="Saldo do dia"
                    valor={formatarCentavos(caixa.saldoDoDiaCentavos)}
                    detalhe="Entradas menos saídas"
                />
            ) : (
                <CartaoDeIndicador
                    rotulo="Lucro"
                    valor={
                        <span
                            className={
                                lucro < 0 ? 'text-destructive' : undefined
                            }
                        >
                            {formatarCentavos(lucro)}
                        </span>
                    }
                    detalhe={`Descontadas comissões de ${formatarCentavos(caixa.comissoesCentavos ?? 0)} e as saídas`}
                />
            )}
        </div>
    );
}
