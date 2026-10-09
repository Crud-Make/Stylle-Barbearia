import AlterarAtendimento from '@/components/caixa/alterar-atendimento';
import ApagarAtendimento from '@/components/caixa/apagar-atendimento';
import type { EdicaoDoCaixa } from '@/components/caixa/alterar-atendimento';
import {
    FormaDoAtendimento,
    QuemAlterou,
} from '@/components/caixa/cartao-de-atendimento';
import {
    Cabecalho,
    Celula,
    Linha,
    Tabela,
    Vazia,
} from '@/components/cadastros/tabela';
import { corDeEntrada } from '@/lib/cores';
import { valorComPlano } from '@/lib/combo';
import { formatarCentavos } from '@/lib/formato';
import type { AtendimentoDoCaixaData } from '@/types';

const colunas = [
    'Hora',
    'Barbeiro',
    'Serviços',
    'Cliente',
    'Pagamento',
    'Caixinha',
    'Valor',
];
export const VAZIO =
    'Nenhum atendimento lançado no dia. Use "Registrar atendimento" a cada cliente atendido.';

/** Atendimentos de hoje em tabela, para o desktop; com a canetinha na última coluna. */
export default function TabelaDeAtendimentos({
    atendimentos,
    edicao,
}: {
    atendimentos: AtendimentoDoCaixaData[];
    edicao: EdicaoDoCaixa | null;
}) {
    return (
        <Tabela>
            <Cabecalho colunas={colunas} />
            <tbody>
                {atendimentos.length === 0 && (
                    <Vazia colunas={colunas.length} texto={VAZIO} />
                )}
                {atendimentos.map((a) => (
                    <Linha key={a.id}>
                        <Celula className="tabular-nums">
                            {a.hora ?? '—'}
                        </Celula>
                        <Celula>{a.barbeiro}</Celula>
                        <Celula>
                            <div className="flex flex-col">
                                <span>
                                    {a.servicos}
                                    {a.corte && ` · 💈 ${a.corte}`}
                                    {a.infantil && ' · 🧒 infantil'}
                                </span>
                                <QuemAlterou atendimento={a} />
                            </div>
                        </Celula>
                        <Celula
                            className={
                                a.cliente === 'Sem cadastro'
                                    ? 'text-muted-foreground'
                                    : undefined
                            }
                        >
                            {a.cliente}
                        </Celula>
                        <Celula>
                            <FormaDoAtendimento
                                forma={a.formaPagamento}
                                doCombo={a.doCombo}
                            />
                        </Celula>
                        <Celula
                            className={`tabular-nums ${a.caixinhaCentavos > 0 ? corDeEntrada : 'text-muted-foreground'}`}
                        >
                            {a.caixinhaCentavos > 0
                                ? formatarCentavos(a.caixinhaCentavos)
                                : '—'}
                        </Celula>
                        <Celula className="whitespace-nowrap">
                            <span
                                className={`font-medium tabular-nums ${corDeEntrada}`}
                            >
                                {formatarCentavos(valorComPlano(a))}
                            </span>
                            {edicao !== null &&
                                a.formaPagamento !== null &&
                                !a.doCombo && (
                                    <>
                                        <AlterarAtendimento
                                            atendimento={a}
                                            edicao={edicao}
                                        />
                                        <ApagarAtendimento
                                            caixaId={edicao.caixaId}
                                            atendimento={a}
                                        />
                                    </>
                                )}
                        </Celula>
                    </Linha>
                ))}
            </tbody>
        </Tabela>
    );
}
