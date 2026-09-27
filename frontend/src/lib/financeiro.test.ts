import { describe, expect, it } from 'vite-plus/test';
import { mesDaComparacao, variacao } from '@/lib/financeiro';

describe('financeiro', () => {
    it('compares with the previous month only when there is a positive base', () => {
        expect(variacao(11200, 10000)).toBe(12);
        expect(variacao(9500, 10000)).toBe(-5);
        expect(variacao(5000, 0)).toBeNull();
        expect(variacao(5000, -2000)).toBeNull();
    });

    it('names the previous month, with the cut day when it is only a stretch', () => {
        expect(mesDaComparacao('2026-08', '2026-08-31')).toBe('agosto');
        expect(mesDaComparacao('2026-08', '2026-08-16')).toBe(
            'agosto (até 16/08)',
        );
        expect(mesDaComparacao('2026-02', '2026-02-28')).toBe('fevereiro');
    });
});
