import CartaoDeIndicador from '@/components/painel/cartao-de-indicador';
import { corDeEntrada, corDeSaida, corDoSaldo } from '@/lib/cores';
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
    const saldo = caixa.saldoDoDiaCentavos;

    return (
        <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <CartaoDeIndicador
                rotulo="💵 Faturamento"
                valor={
                    <span className={corDeEntrada}>
                        {formatarCentavos(caixa.faturamentoCentavos)}
                    </span>
                }
                detalhe="Serviços e vendas, sem caixinha"
            />
            <CartaoDeIndicador
                rotulo="🎟️ Ticket médio"
                valor={
                    caixa.ticketMedioCentavos === null
                        ? '—'
                        : formatarCentavos(caixa.ticketMedioCentavos)
                }
                detalhe={`${pagos} ${pagos === 1 ? 'atendimento pago' : 'atendimentos pagos'}`}
            />
            <CartaoDeIndicador
                rotulo="💸 Saídas"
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
            {lucro === null ? (
                <CartaoDeIndicador
                    rotulo={saldo < 0 ? '📉 Saldo do dia' : '📈 Saldo do dia'}
                    valor={
                        <span className={corDoSaldo(saldo)}>
                            {formatarCentavos(saldo)}
                        </span>
                    }
                    detalhe="Entradas menos saídas"
                />
            ) : (
                <CartaoDeIndicador
                    rotulo={lucro < 0 ? '📉 Lucro' : '🤑 Lucro'}
                    valor={
                        <span className={corDoSaldo(lucro)}>
                            {formatarCentavos(lucro)}
                        </span>
                    }
                    detalhe={`Descontadas comissões de ${formatarCentavos(caixa.comissoesCentavos ?? 0)} e as saídas`}
                />
            )}
        </div>
    );
}
