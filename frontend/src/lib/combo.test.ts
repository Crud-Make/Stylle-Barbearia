import { describe, expect, it } from 'vite-plus/test';
import { tabelaDoAtendimento, valorSugerido } from '@/lib/combo';
import type { ComboDoClienteData, OpcaoDeServicoData } from '@/types';

const servicos: OpcaoDeServicoData[] = [
    { id: 'c', nome: 'Cabelo', categoria: 'comum', precoCentavos: 3000 },
    { id: 's', nome: 'Sobrancelha', categoria: 'comum', precoCentavos: 1000 },
    { id: 'p', nome: 'Pigmentação', categoria: 'extra', precoCentavos: 3000 },
    { id: 'b', nome: 'Barba', categoria: 'comum', precoCentavos: 3000 },
];
const combo: ComboDoClienteData = {
    assinaturaId: 'a',
    plano: 'Combo Master · Cabelo',
    restam: 3,
    total: 4,
    servicoIds: ['c'],
    sobrancelhaDisponivel: true,
    mensal: false,
    saldos: [],
    valorPorUsoCentavos: 2500,
};
const planoMensal: ComboDoClienteData = {
    ...combo,
    plano: 'Plano Master',
    restam: 7,
    total: 8,
    servicoIds: ['c', 'b'],
    sobrancelhaDisponivel: false,
    mensal: true,
};

describe('tabelaDoAtendimento', () => {
    it('sums the price list without a combo', () => {
        expect(tabelaDoAtendimento(['c', 'p'], servicos, null)).toBe(6000);
    });

    it('gives the combo service and the eyebrow for free and halves extras', () => {
        expect(tabelaDoAtendimento(['c', 's', 'p', 'b'], servicos, combo)).toBe(
            1500 + 3000,
        );
    });

    it('charges the eyebrow once the free one was used', () => {
        expect(
            tabelaDoAtendimento(['c', 's'], servicos, {
                ...combo,
                sobrancelhaDisponivel: false,
            }),
        ).toBe(1000);
    });

    it('takes every service with balance from the monthly plan, with no Club perks', () => {
        expect(
            tabelaDoAtendimento(['c', 'b', 's', 'p'], servicos, planoMensal),
        ).toBe(1000 + 3000);
    });

    it('charges the monthly plan service with no balance left', () => {
        expect(
            tabelaDoAtendimento(['c', 'b'], servicos, {
                ...planoMensal,
                servicoIds: ['c'],
            }),
        ).toBe(3000);
    });
});

describe('valorSugerido', () => {
    it('pelo plano, com tudo coberto, vai 0,00 e não o campo vazio', () => {
        expect(valorSugerido(0, true)).toBe('0,00');
        expect(valorSugerido(0, false)).toBe('');
        expect(valorSugerido(1500, true)).toBe('15,00');
    });
});
