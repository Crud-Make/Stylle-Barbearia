import { useState } from 'react';
import {
    diasDoMes,
    juntarAniversario,
    separarAniversario,
} from '@/lib/aniversario';
import type { PartesDoAniversario } from '@/lib/aniversario';

/**
 * Dia, mês e ano do aniversário escolhidos em separado. Trocar para um mês mais curto puxa o dia
 * para o último que ele tem (31 → 30 em abril). `valor` é o que vai para o servidor.
 */
export function useAniversario(inicial: string | null | undefined) {
    const [partes, setPartes] = useState<PartesDoAniversario>(() =>
        separarAniversario(inicial),
    );

    const mudar = (mudanca: Partial<PartesDoAniversario>) =>
        setPartes((atual) => {
            const novo = { ...atual, ...mudanca };
            const limite = diasDoMes(novo.mes);

            return novo.dia !== '' && Number(novo.dia) > limite
                ? { ...novo, dia: String(limite) }
                : novo;
        });

    return { partes, mudar, valor: juntarAniversario(partes) };
}
