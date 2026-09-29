import { describe, expect, it } from 'vite-plus/test';
import { ganhoBruto, ordenarPorRecebe, reguaDoAcerto } from '@/lib/acerto';
import type { AcertoDoBarbeiroData } from '@/types';

function acerto(
    nome: string,
    partes: Partial<AcertoDoBarbeiroData>,
): AcertoDoBarbeiroData {
    return {
        id: nome,
        nome,
        atendimentos: 0,
        servicosCentavos: 0,
        comissaoServicosCentavos: 0,
        comissaoProdutosCentavos: 0,
        caixinhaCentavos: 0,
        valesCentavos: 0,
        aReceberCentavos: 0,
        salarioCentavos: 0,
        ...partes,
    };
}

const eduardo = acerto('Eduardo', {
    comissaoServicosCentavos: 60000,
    comissaoProdutosCentavos: 1000,
    caixinhaCentavos: 2000,
    valesCentavos: 5000,
    aReceberCentavos: 58000,
});
const neto = acerto('Neto', {
    comissaoServicosCentavos: 12000,
    aReceberCentavos: 12000,
});

describe('acerto dos barbeiros', () => {
    it('soma cortes, produtos e caixinha, sem os vales', () => {
        expect(ganhoBruto(eduardo)).toBe(63000);
    });

    it('usa o maior ganho do mês como régua das barras', () => {
        expect(reguaDoAcerto([neto, eduardo])).toBe(63000);
        expect(reguaDoAcerto([])).toBe(0);
    });

    it('ordena de quem mais recebe para quem menos', () => {
        expect(ordenarPorRecebe([neto, eduardo]).map((a) => a.nome)).toEqual([
            'Eduardo',
            'Neto',
        ]);
    });

    it('soma o salário fixo de quem tem', () => {
        expect(
            ganhoBruto(
                acerto('Ariele', {
                    salarioCentavos: 60000,
                    aReceberCentavos: 60000,
                }),
            ),
        ).toBe(60000);
    });
});
