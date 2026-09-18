import { describe, expect, it } from 'vite-plus/test';
import {
    corDeEntrada,
    corDeSaida,
    corDoBarbeiro,
    corDoSaldo,
} from '@/lib/cores';

describe('cores', () => {
    it('paints money green when it comes in and red when it goes out', () => {
        expect(corDoSaldo(1500)).toBe(corDeEntrada);
        expect(corDoSaldo(-1)).toBe(corDeSaida);
        expect(corDoSaldo(0)).toBeUndefined();
    });

    it('gives each barber a colour by grid position and repeats after six', () => {
        expect(corDoBarbeiro(0).ponto).toBe('bg-sky-500');
        expect(corDoBarbeiro(1).ponto).toBe('bg-emerald-500');
        expect(corDoBarbeiro(6)).toEqual(corDoBarbeiro(0));
    });
});
