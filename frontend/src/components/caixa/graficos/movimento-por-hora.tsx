import { CartaoDeGrafico } from '@/components/financeiro/pecas-do-grafico';
import { alturaDaBarra, azul } from '@/lib/graficos';
import type { HoraDoCaixaData } from '@/types';

const ALTURA = 110;

/** Atendimentos lançados em cada hora do dia, com o número em cima da barra e a hora mais cheia. */
export default function MovimentoPorHora({
    horas,
}: {
    horas: HoraDoCaixaData[];
}) {
    const maior = Math.max(0, ...horas.map((h) => h.atendimentos));
    const pico = horas.find((h) => h.atendimentos === maior && maior > 0);

    return (
        <CartaoDeGrafico
            titulo="Movimento por hora"
            contexto={pico ? `mais cheio às ${pico.hora}h` : undefined}
            vazio={
                horas.length === 0
                    ? 'Caixa lançado depois, sem hora dos atendimentos.'
                    : null
            }
        >
            <div
                className="flex items-end gap-1"
                style={{ height: ALTURA + 18 }}
            >
                {horas.map((h) => (
                    <div
                        key={h.hora}
                        className="flex flex-1 flex-col items-center"
                        title={`${h.hora}h: ${h.atendimentos} ${h.atendimentos === 1 ? 'atendimento' : 'atendimentos'}`}
                    >
                        <span className="text-muted-foreground mb-1 text-[11px] font-semibold tabular-nums">
                            {h.atendimentos === 0 ? '' : h.atendimentos}
                        </span>
                        <div
                            className="w-full rounded-t"
                            style={{
                                height: alturaDaBarra(
                                    h.atendimentos,
                                    maior,
                                    ALTURA,
                                ),
                                background:
                                    h.atendimentos === 0
                                        ? azul.vazio
                                        : azul.forte,
                            }}
                        />
                    </div>
                ))}
            </div>
            <div className="flex gap-1 border-t pt-2">
                {horas.map((h) => (
                    <span
                        key={h.hora}
                        className="text-muted-foreground flex-1 text-center text-[10px] tabular-nums"
                    >
                        {h.hora}h
                    </span>
                ))}
            </div>
        </CartaoDeGrafico>
    );
}
