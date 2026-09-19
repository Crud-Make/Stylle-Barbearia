import { describe, expect, it } from 'vite-plus/test';
import { mascararAniversario } from '@/lib/aniversario';

describe('mascararAniversario', () => {
    it('põe as barras conforme os dígitos chegam', () => {
        expect(mascararAniversario('2')).toBe('2');
        expect(mascararAniversario('220')).toBe('22/0');
        expect(mascararAniversario('2209')).toBe('22/09');
        expect(mascararAniversario('22091995')).toBe('22/09/1995');
    });

    it('ignora o que não é dígito e corta depois do ano', () => {
        expect(mascararAniversario('22/09/19950')).toBe('22/09/1995');
        expect(mascararAniversario('ab')).toBe('');
    });
});
