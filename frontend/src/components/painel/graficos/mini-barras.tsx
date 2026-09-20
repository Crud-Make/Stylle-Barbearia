import { alturaDaBarra, azul, diaEMes } from '@/lib/graficos';

/**
 * Gráfico pequeno de barras, para caber dentro de um cartão: o último dia em azul forte, os
 * anteriores em azul claro. Serve tanto para contagem quanto para dinheiro — quem chama diz o
 * texto do balão.
 */
export default function MiniBarras({
    pontos,
    altura = 40,
    rodape,
}: {
    pontos: { data: string; valor: number; balao: string }[];
    altura?: number;
    rodape?: string;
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
                            background:
                                indice === pontos.length - 1
                                    ? azul.forte
                                    : ponto.valor === 0
                                      ? azul.vazio
                                      : azul.claro,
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
