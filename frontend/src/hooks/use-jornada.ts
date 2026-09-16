import { useState } from 'react';
import type { DiaDeJornadaData } from '@/types';

export type CampoDeHora = 'inicio' | 'fim' | 'almocoInicio' | 'almocoFim';

/** Estado editável dos sete dias da jornada, com "copiar o primeiro dia para os outros". */
export function useJornada(salva: DiaDeJornadaData[]) {
    const [dias, setDias] = useState(salva);

    function alterar(indice: number, mudanca: Partial<DiaDeJornadaData>) {
        setDias((atual) =>
            atual.map((dia, i) =>
                i === indice ? { ...dia, ...mudanca } : dia,
            ),
        );
    }

    function marcarTrabalho(indice: number, trabalha: boolean) {
        const dia = dias[indice];
        alterar(indice, {
            trabalha,
            inicio: dia.inicio ?? '09:00',
            fim: dia.fim ?? '19:00',
        });
    }

    /** Copia horários da segunda para os outros dias trabalhados. */
    function copiarPrimeiroDia() {
        const [primeiro] = dias;
        setDias((atual) =>
            atual.map((dia, i) =>
                i === 0 || !dia.trabalha
                    ? dia
                    : { ...primeiro, diaSemana: dia.diaSemana },
            ),
        );
    }

    return { dias, alterar, marcarTrabalho, copiarPrimeiroDia };
}
