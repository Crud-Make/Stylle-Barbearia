import {
    diasDaSemana,
    faixaPorExtenso,
    faixasDoMapa,
    rotuloDaFaixa,
    tomDoMapa,
    tonsDoMapa,
} from '@/lib/graficos';
import type { FaixaDeHorarioData } from '@/types';

type Contagem = Map<string, number>;

function Celula({
    dia,
    hora,
    cortes,
    maior,
}: {
    dia: string;
    hora: number;
    cortes: number;
    maior: number;
}) {
    const tom = tomDoMapa(cortes, maior);

    return (
        <span
            title={`${dia}, ${faixaPorExtenso(hora)}: ${cortes} cortes`}
            className="flex h-6 items-center justify-center rounded text-[10px] tabular-nums"
            style={{
                background: tonsDoMapa[tom],
                color: tom >= 3 ? '#ffffff' : '#141413',
            }}
        >
            {cortes === 0 ? '' : cortes}
        </span>
    );
}

function Mapa({ porChave, maior }: { porChave: Contagem; maior: number }) {
    return (
        <div className="flex gap-2">
            <div className="flex flex-col gap-1 pt-5">
                {diasDaSemana.map((dia) => (
                    <span
                        key={dia.iso}
                        className="text-muted-foreground flex h-6 items-center text-[11px]"
                    >
                        {dia.nome}
                    </span>
                ))}
            </div>
            <div className="grow">
                <div className="mb-1 grid grid-cols-7 gap-1">
                    {faixasDoMapa.map((hora) => (
                        <span
                            key={hora}
                            className="text-muted-foreground text-center text-[10px] tabular-nums"
                        >
                            {rotuloDaFaixa(hora)}
                        </span>
                    ))}
                </div>
                <div className="flex flex-col gap-1">
                    {diasDaSemana.map((dia) => (
                        <div key={dia.iso} className="grid grid-cols-7 gap-1">
                            {faixasDoMapa.map((hora) => (
                                <Celula
                                    key={hora}
                                    dia={dia.nome}
                                    hora={hora}
                                    cortes={
                                        porChave.get(`${dia.iso}-${hora}`) ?? 0
                                    }
                                    maior={maior}
                                />
                            ))}
                        </div>
                    ))}
                </div>
            </div>
        </div>
    );
}

function Legenda() {
    return (
        <div className="text-muted-foreground flex items-center gap-1.5 text-[11px]">
            <span>menos</span>
            {tonsDoMapa.map((tom) => (
                <span
                    key={tom}
                    aria-hidden="true"
                    className="h-2.5 w-6 rounded-sm"
                    style={{ background: tom }}
                />
            ))}
            <span>mais</span>
        </div>
    );
}

/** Mapa de calor: dia da semana × faixa de duas horas, somando os últimos 30 dias. */
export default function HorariosMaisCheios({
    horarios,
}: {
    horarios: FaixaDeHorarioData[];
}) {
    const porChave: Contagem = new Map(
        horarios.map((faixa) => [
            `${faixa.diaSemana}-${faixa.hora}`,
            faixa.atendimentos,
        ]),
    );
    const maior = Math.max(...horarios.map((f) => f.atendimentos), 0);

    return (
        <div className="bg-card flex flex-col gap-4 rounded-xl border p-5 shadow-sm">
            <div className="flex flex-wrap items-baseline justify-between gap-2">
                <h3 className="font-semibold">Horários mais cheios</h3>
                <span className="text-muted-foreground text-xs">
                    últimos 30 dias
                </span>
            </div>

            {maior === 0 ? (
                <p className="text-muted-foreground py-8 text-center text-sm">
                    Ainda não há cortes com hora lançada nos últimos 30 dias.
                </p>
            ) : (
                <>
                    <Mapa porChave={porChave} maior={maior} />
                    <Legenda />
                </>
            )}
        </div>
    );
}
