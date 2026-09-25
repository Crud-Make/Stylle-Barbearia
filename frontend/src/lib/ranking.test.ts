import { describe, expect, it } from 'vite-plus/test';
import { contagem, medalha } from '@/lib/ranking';

describe('ranking', () => {
    it('gives medals to the podium and ordinals after it', () => {
        expect([1, 2, 3, 4, 10].map(medalha)).toEqual([
            '🥇',
            '🥈',
            '🥉',
            '4º',
            '10º',
        ]);
    });

    it('pluralizes the count', () => {
        expect(contagem(1, 'serviço', 'serviços')).toBe('1 serviço');
        expect(contagem(0, 'serviço', 'serviços')).toBe('0 serviços');
        expect(contagem(55, 'serviço', 'serviços')).toBe('55 serviços');
    });
});
