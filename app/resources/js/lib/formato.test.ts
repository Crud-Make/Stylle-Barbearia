import { describe, expect, it } from 'vite-plus/test';
import {
    formatarDinheiro,
    formatarPercentual,
    formatarTelefone,
} from '@/lib/formato';

describe('formato', () => {
    it('formats money in reais', () => {
        expect(formatarDinheiro('1250.50')).toBe('R$ 1.250,50');
    });

    it('formats percentages without trailing zeros', () => {
        expect(formatarPercentual('50.00')).toBe('50%');
        expect(formatarPercentual('12.50')).toBe('12,5%');
    });

    it('formats brazilian mobile and landline numbers, keeping foreign ones', () => {
        expect(formatarTelefone('+5561999998888')).toBe('(61) 99999-8888');
        expect(formatarTelefone('+556133334444')).toBe('(61) 3333-4444');
        expect(formatarTelefone('+14155552671')).toBe('+14155552671');
    });
});
