import { describe, expect, it } from 'vitest';
import { progressoDaFidelidade } from '@/lib/fidelidade';

function fidelidade(atendimentosNoMes: number) {
    return {
        atendimentosNoMes,
        atendimentosPorCorte: 3,
        ganhouCorte: atendimentosNoMes >= 3,
    };
}

describe('progressoDaFidelidade', () => {
    it.each([
        [0, 'Fidelidade: 0 de 3 no mês'],
        [2, 'Fidelidade: 2 de 3 no mês'],
        [3, 'Fidelidade: 3 de 3 no mês'],
    ])('%i atendimentos → %s', (atendimentos, texto) => {
        expect(progressoDaFidelidade(fidelidade(atendimentos))).toBe(texto);
    });

    it('para na meta quando o cliente passa dela', () => {
        expect(progressoDaFidelidade(fidelidade(5))).toBe(
            'Fidelidade: 3 de 3 no mês',
        );
    });
});
