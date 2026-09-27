import { describe, expect, it } from 'vite-plus/test';
import {
    centavosNoCampo,
    FUNDOS_RAPIDOS,
    saudacao,
} from '@/lib/abertura-do-caixa';

describe('abertura do caixa', () => {
    it('cumprimenta conforme a hora', () => {
        expect(saudacao(7)).toBe('Bom dia');
        expect(saudacao(11)).toBe('Bom dia');
        expect(saudacao(12)).toBe('Boa tarde');
        expect(saudacao(17)).toBe('Boa tarde');
        expect(saudacao(18)).toBe('Boa noite');
    });

    it('põe o fundo rápido no formato do campo de dinheiro', () => {
        expect(FUNDOS_RAPIDOS.map(centavosNoCampo)).toEqual([
            '0,00',
            '50,00',
            '100,00',
            '200,00',
        ]);
    });
});
