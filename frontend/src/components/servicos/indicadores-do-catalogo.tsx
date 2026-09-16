import type { ReactNode } from 'react';
import type { ResumoDoCatalogo } from '@/hooks/use-catalogo-de-servicos';
import { formatarDinheiro } from '@/lib/formato';

function Indicador({
    rotulo,
    valor,
    detalhe,
}: {
    rotulo: string;
    valor: ReactNode;
    detalhe: string;
}) {
    return (
        <div className="flex flex-col gap-1 px-5 py-3 sm:px-6 sm:py-4">
            <span className="text-muted-foreground text-sm">{rotulo}</span>
            <span className="text-2xl leading-8 font-semibold tracking-tight tabular-nums">
                {valor}
            </span>
            <span className="text-muted-foreground text-xs">{detalhe}</span>
        </div>
    );
}

const dinheiro = (valor: number | null): string =>
    valor === null ? '—' : formatarDinheiro(String(valor));

/** Faixa de números do catálogo: ativos, preço médio e a faixa de preço (só dos ativos). */
export default function IndicadoresDoCatalogo({
    resumo,
}: {
    resumo: ResumoDoCatalogo;
}) {
    const inativos = resumo.total - resumo.ativos;

    return (
        <div className="bg-card grid divide-y rounded-xl border shadow-sm sm:grid-cols-3 sm:divide-x sm:divide-y-0">
            <Indicador
                rotulo="Serviços ativos"
                valor={resumo.ativos}
                detalhe={
                    inativos === 0
                        ? 'todos disponíveis para lançar'
                        : `${inativos} ${inativos === 1 ? 'inativo' : 'inativos'} fora do lançamento`
                }
            />
            <Indicador
                rotulo="Preço médio"
                valor={dinheiro(resumo.precoMedio)}
                detalhe="preço de tabela"
            />
            <Indicador
                rotulo="Faixa de preço"
                valor={
                    resumo.menorPreco === resumo.maiorPreco
                        ? dinheiro(resumo.menorPreco)
                        : `${dinheiro(resumo.menorPreco)} a ${dinheiro(resumo.maiorPreco)}`
                }
                detalhe="do mais barato ao mais caro"
            />
        </div>
    );
}
