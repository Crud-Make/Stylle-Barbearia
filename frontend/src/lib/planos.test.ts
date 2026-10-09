import { describe, expect, it } from 'vitest';
import {
    contagemDoPlano,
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
    it('no plano mensal dá cada serviço e os dois juntos', () => {
        expect(
            opcoesDeVinda([cabelo, barba], true).map((o) => o.rotulo),
        ).toEqual(['Cabelo', 'Barba', 'Cabelo e Barba']);
    });

    it('serviço sem saldo some e o combo não junta serviços', () => {
        expect(opcoesDeVinda([cabelo, { ...barba, restam: 0 }], true)).toEqual([
            { rotulo: 'Cabelo', servicoIds: ['c'] },
        ]);
        expect(opcoesDeVinda([cabelo, barba], false)).toHaveLength(2);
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
