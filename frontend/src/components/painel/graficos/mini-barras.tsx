import { alturaDaBarra, corDoDia, diaEMes } from '@/lib/graficos';

/**
 * Gráfico pequeno de barras, para caber dentro de um cartão. Com `metaPorDia`, cada barra fica
 * verde (bateu) ou vermelha (ficou abaixo); sem meta, fica no azul de sempre. Serve para contagem
 * e para dinheiro — quem chama diz o texto do balão.
 */
export default function MiniBarras({
    pontos,
    altura = 40,
    rodape,
    metaPorDia = null,
}: {
    pontos: { data: string; valor: number; balao: string }[];
    altura?: number;
    rodape?: string;
    metaPorDia?: number | null;
}) {
    const maior = Math.max(...pontos.map((p) => p.valor), 0);

    if (pontos.length === 0 || maior === 0) {
        return null;
    }

    return (
        <div className="flex flex-col gap-1">
            <div className="flex items-end gap-0.5" style={{ height: altura }}>
                {pontos.map((ponto, indice) => (
                    <div
                        key={ponto.data}
                        title={`${diaEMes(ponto.data)}: ${ponto.balao}`}
                        className="flex-1 rounded-t"
                        style={{
                            height: alturaDaBarra(ponto.valor, maior, altura),
                            background: corDoDia(
                                ponto.valor,
                                metaPorDia,
                                indice === pontos.length - 1,
                            ),
                        }}
                    />
                ))}
            </div>
            {rodape !== undefined && (
                <span className="text-muted-foreground text-xs">{rodape}</span>
            )}
        </div>
    );
}
