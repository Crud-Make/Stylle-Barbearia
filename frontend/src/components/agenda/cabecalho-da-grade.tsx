import FotoDoProfissional from '@/components/cadastros/foto-do-profissional';
import { corDoBarbeiro } from '@/lib/cores';
import { cn } from '@/lib/utils';
import type { BarbeiroNaAgendaData } from '@/types';

/** Primeira linha da grade, fixa ao rolar: foto, nome, a cor dos horários e a jornada de cada barbeiro. */
export default function CabecalhoDaGrade({
    barbeiros,
    cores,
}: {
    barbeiros: BarbeiroNaAgendaData[];
    /** Posição de cada um na grade inteira, que dá a cor. */
    cores: number[];
}) {
    return (
        <>
            <div
                className="bg-card sticky top-0 left-0 z-30 border-b"
                style={{ gridRow: 1, gridColumn: 1 }}
            />
            {barbeiros.map((barbeiro, i) => (
                <div
                    key={barbeiro.id}
                    style={{ gridRow: 1, gridColumn: i + 2 }}
                    className="bg-card sticky top-0 z-20 flex items-center justify-between gap-2 border-b border-l px-3 py-2"
                >
                    <span className="flex items-center gap-2 font-semibold">
                        <FotoDoProfissional
                            nome={barbeiro.nome}
                            fotoUrl={barbeiro.fotoUrl}
                            className="size-7"
                            classeDasIniciais="text-[0.625rem]"
                        />
                        {barbeiro.nome}
                        <span
                            aria-hidden
                            className={cn(
                                'size-2.5 rounded-full',
                                corDoBarbeiro(cores[i]).ponto,
                            )}
                        />
                    </span>
                    <span className="text-muted-foreground text-xs tabular-nums">
                        {barbeiro.inicio
                            ? `${barbeiro.inicio}–${barbeiro.fim}`
                            : '🏖️ Folga'}
                    </span>
                </div>
            ))}
        </>
    );
}
