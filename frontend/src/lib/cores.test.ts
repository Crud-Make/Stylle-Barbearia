import { describe, expect, it } from 'vite-plus/test';
import { corDeEntrada, corDeSaida, corDoSaldo } from '@/lib/cores';

describe('cores', () => {
    it('paints money green when it comes in and red when it goes out', () => {
        expect(corDoSaldo(1500)).toBe(corDeEntrada);
        expect(corDoSaldo(-1)).toBe(corDeSaida);
        expect(corDoSaldo(0)).toBeUndefined();
    });
});
