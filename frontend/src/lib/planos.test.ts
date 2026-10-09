import { describe, expect, it } from 'vitest';
import {
    contagemDoPlano,
    corDoPlano,
    diaEMes,
    emojiDoPlano,
    opcoesDeVinda,
} from '@/lib/planos';

const cabelo = { id: 'c', nome: 'Cabelo', restam: 2 };
const barba = { id: 'b', nome: 'Barba', restam: 1 };

describe('contagemDoPlano', () => {
    it('conta os dias e esquenta a cor perto do fim', () => {
        expect(contagemDoPlano(23)).toEqual({
            texto: 'Faltam 23 dias',
            tom: 'ok',
        });
        expect(contagemDoPlano(7)).toEqual({
            texto: 'Faltam 7 dias',
            tom: 'perto',
        });
        expect(contagemDoPlano(1)).toEqual({
            texto: 'Falta 1 dia',
            tom: 'acabando',
        });
        expect(contagemDoPlano(0)).toEqual({
            texto: 'Vence hoje',
            tom: 'acabando',
        });
        expect(contagemDoPlano(null)).toEqual({
            texto: 'Até usar tudo',
            tom: 'ok',
        });
    });
});

describe('opcoesDeVinda', () => {
    it('dá cada serviço e os dois juntos', () => {
        expect(opcoesDeVinda([cabelo, barba]).map((o) => o.rotulo)).toEqual([
            'Cabelo',
            'Barba',
            'Cabelo e Barba',
        ]);
    });

    it('serviço sem saldo some', () => {
        expect(opcoesDeVinda([cabelo, { ...barba, restam: 0 }])).toEqual([
            { rotulo: 'Cabelo', servicoIds: ['c'] },
        ]);
    });
});

it('diaEMes mostra só dia e mês', () => {
    expect(diaEMes('2026-10-12')).toBe('12/10');
});

it('emojiDoPlano dá um emoji para cada plano', () => {
    expect(emojiDoPlano('Plano Master')).toBe('👑');
    expect(emojiDoPlano('Plano Premium')).toBe('💎');
    expect(emojiDoPlano('Plano VIP')).toBe('⭐');
    expect(emojiDoPlano('Combo Master · Cabelo')).toBe('🎟️');
});

it('corDoPlano separa os planos por cor', () => {
    expect(corDoPlano('Plano Master')).toBe('bg-amber-500');
    expect(corDoPlano('Plano Premium')).toBe('bg-purple-600');
    expect(corDoPlano('Plano VIP')).toBe('bg-blue-600');
});
