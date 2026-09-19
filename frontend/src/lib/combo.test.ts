import { describe, expect, it } from 'vite-plus/test';
import { tabelaDoAtendimento } from '@/lib/combo';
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
});
