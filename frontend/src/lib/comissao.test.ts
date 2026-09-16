import { describe, expect, it } from 'vite-plus/test';
import { periodoDaComissao, resumoDaComissao } from '@/lib/comissao';

describe('resumoDaComissao', () => {
    it('shows a fixed commission as a single percentage', () => {
        expect(
            resumoDaComissao({
                periodo: 'semanal',
                faixas: [{ a_partir_de: 0, percentual: '40.00' }],
            }),
        ).toBe('40%');
    });

    it('shows each tier after the first with its starting count', () => {
        expect(
            resumoDaComissao({
                periodo: 'mensal',
                faixas: [
                    { a_partir_de: 0, percentual: '50.00' },
                    { a_partir_de: 30, percentual: '60.00' },
                ],
            }),
        ).toBe('50%, 60% a partir de 30');
    });
});

describe('periodoDaComissao', () => {
    it('names the period in lower case', () => {
        expect(periodoDaComissao({ periodo: 'mensal', faixas: [] })).toBe(
            'mensal',
        );
    });
});
