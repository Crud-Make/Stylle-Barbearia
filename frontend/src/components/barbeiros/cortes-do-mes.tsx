import {
    Cabecalho,
    Celula,
    Linha,
    Tabela,
    Vazia,
} from '@/components/cadastros/tabela';
import { formatarDiaMes } from '@/lib/datas';
import type { CorteFeitoData } from '@/types';

const colunas = ['Dia', 'Cliente', 'Serviços', 'Corte do cardápio'];

/** Cada corte que o barbeiro fechou no caixa no mês, do mais recente ao mais antigo. */
export default function CortesDoMes({ cortes }: { cortes: CorteFeitoData[] }) {
    return (
        <div className="flex flex-col gap-3">
            <h3 className="font-semibold">✂️ Cabelos cortados no mês</h3>
            <Tabela>
                <Cabecalho colunas={colunas} />
                <tbody>
                    {cortes.length === 0 && (
                        <Vazia
                            colunas={colunas.length}
                            texto="Nenhum corte fechado no caixa neste mês."
                        />
                    )}
                    {cortes.map((corte) => (
                        <Linha key={corte.id}>
                            <Celula className="whitespace-nowrap tabular-nums">
                                {formatarDiaMes(corte.data)}
                                {corte.hora && (
                                    <span className="text-muted-foreground">
                                        {' '}
                                        {corte.hora}
                                    </span>
                                )}
                            </Celula>
                            <Celula className="font-medium">
                                {corte.cliente ?? (
                                    <span className="text-muted-foreground font-normal">
                                        Sem cadastro
                                    </span>
                                )}
                            </Celula>
                            <Celula>{corte.servicos || '—'}</Celula>
                            <Celula>
                                {corte.corte ? `💈 ${corte.corte}` : '—'}
                            </Celula>
                        </Linha>
                    ))}
                </tbody>
            </Tabela>
        </div>
    );
}
