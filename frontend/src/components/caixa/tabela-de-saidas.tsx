import {
    Cabecalho,
    Celula,
    Linha,
    Tabela,
    Vazia,
} from '@/components/cadastros/tabela';
import { Badge } from '@/components/ui/badge';
import { corDeSaida } from '@/lib/cores';
import { emojiDaDespesa, emojiDaForma } from '@/lib/emojis';
import {
    formatarCentavos,
    nomesDeCategoriaDespesa,
    nomesDeFormaPagamento,
} from '@/lib/formato';
import type { SaidaDoCaixaData } from '@/types';

const colunas = ['Hora', 'Descrição', 'Tipo', 'Pago com', 'Valor'];

/** Saídas do dia em tabela (telas médias para cima), com o total no rodapé. */
export default function TabelaDeSaidas({
    saidas,
    totalCentavos,
}: {
    saidas: SaidaDoCaixaData[];
    totalCentavos: number;
}) {
    return (
        <Tabela>
            <Cabecalho colunas={colunas} />
            <tbody>
                {saidas.length === 0 && (
                    <Vazia
                        colunas={colunas.length}
                        texto="Nenhuma saída no dia. 🙌"
                    />
                )}
                {saidas.map((saida) => (
                    <Linha key={saida.id}>
                        <Celula className="tabular-nums">{saida.hora}</Celula>
                        <Celula>
                            <div className="flex flex-col">
                                <span>{saida.descricao}</span>
                                {saida.profissional !== null && (
                                    <span className="text-muted-foreground text-xs">
                                        {saida.profissional}
                                    </span>
                                )}
                            </div>
                        </Celula>
                        <Celula>
                            <Badge variant="outline">
                                {emojiDaDespesa[saida.categoria]}{' '}
                                {nomesDeCategoriaDespesa[saida.categoria]}
                            </Badge>
                        </Celula>
                        <Celula>
                            {emojiDaForma[saida.forma]}{' '}
                            {nomesDeFormaPagamento[saida.forma]}
                        </Celula>
                        <Celula
                            className={`font-medium tabular-nums ${corDeSaida}`}
                        >
                            − {formatarCentavos(saida.valorCentavos)}
                        </Celula>
                    </Linha>
                ))}
                {saidas.length > 0 && (
                    <Linha>
                        <Celula className="font-semibold">
                            Total de saídas
                        </Celula>
                        <Celula>{null}</Celula>
                        <Celula>{null}</Celula>
                        <Celula>{null}</Celula>
                        <Celula
                            className={`font-semibold tabular-nums ${corDeSaida}`}
                        >
                            − {formatarCentavos(totalCentavos)}
                        </Celula>
                    </Linha>
                )}
            </tbody>
        </Tabela>
    );
}
