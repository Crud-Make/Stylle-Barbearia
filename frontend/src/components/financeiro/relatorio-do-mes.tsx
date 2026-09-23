import {
    Cabecalho,
    Celula,
    Linha,
    Tabela,
} from '@/components/cadastros/tabela';
import { corDeEntrada, corDeSaida, corDoSaldo } from '@/lib/cores';
import { partesDoDia } from '@/lib/datas';
import { formatarCentavos } from '@/lib/formato';
import { cn } from '@/lib/utils';
import type { DiaDoFinanceiroData, FinanceiroDoMesData } from '@/types';

const situacaoDoCaixa: Record<string, string> = {
    fechado: '🔒 Fechado',
    aberto: '🟢 Aberto',
};

/** Um dia do relatório; dia sem caixa e sem movimento fica apagado. */
function LinhaDoDia({ dia }: { dia: DiaDoFinanceiroData }) {
    const { semana, dia: numero } = partesDoDia(dia.data);
    const parado = dia.caixa === null && dia.entradasCentavos === 0;

    return (
        <Linha inativa={parado}>
            <Celula className="whitespace-nowrap">
                {numero} <span className="text-muted-foreground">{semana}</span>
            </Celula>
            <Celula className="tabular-nums">{dia.atendimentos}</Celula>
            <Celula
                className={cn(
                    'tabular-nums',
                    dia.entradasCentavos > 0 && corDeEntrada,
                )}
            >
                {formatarCentavos(dia.entradasCentavos)}
            </Celula>
            <Celula
                className={cn(
                    'tabular-nums',
                    dia.comissoesCentavos > 0 && corDeSaida,
                )}
            >
                {formatarCentavos(dia.comissoesCentavos)}
            </Celula>
            <Celula
                className={cn(
                    'tabular-nums',
                    dia.saidasCentavos > 0 && corDeSaida,
                )}
            >
                {formatarCentavos(dia.saidasCentavos)}
            </Celula>
            <Celula
                className={cn(
                    'font-medium tabular-nums',
                    !parado && corDoSaldo(dia.lucroCentavos),
                )}
            >
                {formatarCentavos(dia.lucroCentavos)}
            </Celula>
            <Celula className="whitespace-nowrap">
                {dia.caixa === null ? '—' : situacaoDoCaixa[dia.caixa]}
            </Celula>
        </Linha>
    );
}

/** O relatório dia a dia do mês, com a linha do total embaixo. */
export default function RelatorioDoMes({
    financeiro,
}: {
    financeiro: FinanceiroDoMesData;
}) {
    return (
        <div className="flex flex-col gap-3">
            <h3 className="font-semibold">📅 Dia a dia</h3>
            <Tabela>
                <Cabecalho
                    colunas={[
                        'Dia',
                        'Atend.',
                        'Entradas',
                        'Comissões',
                        'Saídas',
                        'Lucro',
                        'Caixa',
                    ]}
                />
                <tbody>
                    {financeiro.dias.map((dia) => (
                        <LinhaDoDia key={dia.data} dia={dia} />
                    ))}
                    <Linha>
                        <Celula className="font-semibold">Mês</Celula>
                        <Celula className="font-semibold tabular-nums">
                            {financeiro.atendimentos}
                        </Celula>
                        <Celula className="font-semibold tabular-nums">
                            {formatarCentavos(financeiro.entradasCentavos)}
                        </Celula>
                        <Celula className="font-semibold tabular-nums">
                            {formatarCentavos(financeiro.comissoesCentavos)}
                        </Celula>
                        <Celula className="font-semibold tabular-nums">
                            {formatarCentavos(financeiro.saidasCentavos)}
                        </Celula>
                        <Celula
                            className={cn(
                                'font-semibold tabular-nums',
                                corDoSaldo(financeiro.lucroCentavos),
                            )}
                        >
                            {formatarCentavos(financeiro.lucroCentavos)}
                        </Celula>
                        <Celula>{null}</Celula>
                    </Linha>
                </tbody>
            </Tabela>
        </div>
    );
}
