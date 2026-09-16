import {
    Cabecalho,
    Celula,
    Linha,
    Tabela,
    Vazia,
} from '@/components/cadastros/tabela';
import { Badge } from '@/components/ui/badge';
import { corDeEntrada } from '@/lib/cores';
import { emojiDaForma } from '@/lib/emojis';
import { formatarCentavos, nomesDeFormaPagamento } from '@/lib/formato';
import type { AtendimentoNaTela, FormaPagamento } from '@/types';

function nomeDoPagamento(forma: string): string {
    const nome = nomesDeFormaPagamento[forma as FormaPagamento] ?? forma;
    const emoji = emojiDaForma[forma as FormaPagamento];

    return emoji === undefined ? nome : `${emoji} ${nome}`;
}

/** Os atendimentos fechados no dia, do mais cedo ao mais tarde. */
export default function ListaDoDia({
    atendimentos,
    mostrarValor,
}: {
    atendimentos: AtendimentoNaTela[];
    mostrarValor: boolean;
}) {
    const colunas = [
        'Hora',
        'Cliente',
        'Barbeiro',
        'Pagamento',
        ...(mostrarValor ? ['Valor'] : []),
    ];

    return (
        <div className="flex flex-col gap-3">
            <div className="flex items-baseline justify-between gap-4">
                <h3 className="font-semibold">✂️ Atendimentos do dia</h3>
                <span className="text-muted-foreground text-sm">
                    {atendimentos.length}{' '}
                    {atendimentos.length === 1 ? 'fechado' : 'fechados'}
                </span>
            </div>
            <Tabela>
                <Cabecalho colunas={colunas} />
                <tbody>
                    {atendimentos.length === 0 && (
                        <Vazia
                            colunas={colunas.length}
                            texto="Nenhum atendimento neste dia. Quando o primeiro corte for fechado no caixa, ele aparece aqui e entra na contagem da meta."
                        />
                    )}
                    {atendimentos.map((atendimento, i) => (
                        <Linha key={i}>
                            <Celula className="tabular-nums">
                                {atendimento.hora ?? '—'}
                            </Celula>
                            <Celula
                                className={
                                    atendimento.cliente === 'Sem cadastro'
                                        ? 'text-muted-foreground'
                                        : undefined
                                }
                            >
                                {atendimento.cliente}
                            </Celula>
                            <Celula>{atendimento.barbeiro}</Celula>
                            <Celula>
                                {atendimento.formaPagamento === null ? (
                                    <Badge variant="outline">Plano</Badge>
                                ) : (
                                    nomeDoPagamento(atendimento.formaPagamento)
                                )}
                            </Celula>
                            {mostrarValor && (
                                <Celula
                                    className={`text-right tabular-nums ${atendimento.formaPagamento === null ? '' : corDeEntrada}`}
                                >
                                    {atendimento.valorCentavos === undefined ||
                                    atendimento.formaPagamento === null
                                        ? '—'
                                        : formatarCentavos(
                                              atendimento.valorCentavos,
                                          )}
                                </Celula>
                            )}
                        </Linha>
                    ))}
                </tbody>
            </Tabela>
        </div>
    );
}
