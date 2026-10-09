import { expect, it } from 'vitest';
import { corDoPrazo, restanteDoPrazo, temaDoPlano } from '@/lib/tema-do-plano';

it('restanteDoPrazo e corDoPrazo mostram o tempo que sobra', () => {
    expect(restanteDoPrazo('2026-10-01', '2026-11-30', 30)).toBe(50);
    expect(restanteDoPrazo('2026-10-01', null, null)).toBe(100);
    expect(corDoPrazo(2).texto).toBe('text-[#F08A7A]');
    expect(corDoPrazo(6).texto).toBe('text-[#F0A86F]');
    expect(corDoPrazo(40).texto).toBe('text-[#7FD1A0]');
    expect(temaDoPlano('Plano VIP').texto).toBe('text-[#6FA8F0]');
});
