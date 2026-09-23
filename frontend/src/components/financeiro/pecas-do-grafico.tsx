import type { ReactNode } from 'react';
import { cn } from '@/lib/utils';

/** Cartão de um gráfico do Financeiro: título, uma linha de contexto e o gráfico, ou o aviso de vazio. */
export function CartaoDeGrafico({
    titulo,
    contexto,
    vazio,
    children,
    className,
}: {
    titulo: string;
    contexto?: ReactNode;
    vazio?: string | null;
    children: ReactNode;
    className?: string;
}) {
    return (
        <div
            className={cn(
                'bg-card flex flex-col gap-3 rounded-xl border p-5 shadow-sm',
                className,
            )}
        >
            <div className="flex flex-wrap items-baseline justify-between gap-2">
                <h3 className="font-semibold">{titulo}</h3>
                {contexto !== undefined && (
                    <span className="text-muted-foreground text-xs">
                        {contexto}
                    </span>
                )}
            </div>
            {vazio ? (
                <p className="text-muted-foreground py-8 text-center text-sm">
                    {vazio}
                </p>
            ) : (
                children
            )}
        </div>
    );
}

/** Legenda de cores: o quadradinho ao lado do texto, que fica na cor normal do texto. */
export function Legenda({
    itens,
}: {
    itens: { cor: string; texto: string }[];
}) {
    return (
        <div className="text-muted-foreground flex flex-wrap items-center gap-x-4 gap-y-1 text-xs">
            {itens.map((item) => (
                <span key={item.texto} className="flex items-center gap-1.5">
                    <span
                        aria-hidden="true"
                        className="size-2.5 rounded-sm"
                        style={{ background: item.cor }}
                    />
                    {item.texto}
                </span>
            ))}
        </div>
    );
}

/** Os números dos dias embaixo das barras; no celular, só de 5 em 5 (e o dia 1), para caber. */
export function EixoDosDias({ datas }: { datas: string[] }) {
    return (
        <div className="flex gap-0.5 border-t pt-2 sm:gap-1">
            {datas.map((data) => {
                const dia = Number(data.slice(8, 10));

                return (
                    <span
                        key={data}
                        className={cn(
                            'text-muted-foreground flex-1 text-center text-[10px] tabular-nums',
                            dia !== 1 &&
                                dia % 5 !== 0 &&
                                'invisible sm:visible',
                        )}
                    >
                        {dia}
                    </span>
                );
            })}
        </div>
    );
}

/** Uma linha de barra deitada: nome e valor em cima, a barra na régua de `regua` embaixo. */
export function BarraDeitada({
    rotulo,
    valor,
    detalhe,
    parte,
    regua,
    cor,
}: {
    rotulo: string;
    valor: string;
    detalhe?: string;
    parte: number;
    regua: number;
    cor: string;
}) {
    return (
        <li className="flex flex-col gap-1.5">
            <div className="flex items-baseline gap-2 text-sm">
                <span className="grow font-medium">{rotulo}</span>
                {detalhe !== undefined && (
                    <span className="text-muted-foreground text-xs">
                        {detalhe}
                    </span>
                )}
                <span className="font-semibold tabular-nums">{valor}</span>
            </div>
            <div className="bg-muted h-3 rounded-full">
                <div
                    className="h-3 rounded-full"
                    style={{
                        width: regua > 0 ? `${(parte / regua) * 100}%` : '0%',
                        background: cor,
                    }}
                />
            </div>
        </li>
    );
}
