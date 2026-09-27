import { describe, expect, it } from 'vite-plus/test';
import { fiadoAntigo, tempoEmAberto } from '@/lib/fiado';

describe('fiado', () => {
    it('fala há quanto tempo o fiado está aberto', () => {
        expect(tempoEmAberto(0)).toBe('desde hoje');
        expect(tempoEmAberto(1)).toBe('há 1 dia');
        expect(tempoEmAberto(50)).toBe('há 50 dias');
    });

    it('destaca o fiado com mais de 30 dias', () => {
        expect(fiadoAntigo(30)).toBe(false);
        expect(fiadoAntigo(31)).toBe(true);
    });
});
