import type { FidelidadeData } from '@/types';

/**
 * "Fidelidade: 2 de 3 no mês". Passando da meta, para em "3 de 3": o que vale é o corte ganho.
 */
export function progressoDaFidelidade(fidelidade: FidelidadeData): string {
    const contados = Math.min(
        fidelidade.atendimentosNoMes,
        fidelidade.atendimentosPorCorte,
    );

    return `Fidelidade: ${contados} de ${fidelidade.atendimentosPorCorte} no mês`;
}
