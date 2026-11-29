import { describe, expect, it } from 'vitest';
import { esperaDoPix, relogio, segundosAte } from './pix';

const agora = new Date('2026-11-05T13:00:00Z').getTime();

describe('pix', () => {
    it('conta os segundos até o prazo, sem passar de zero', () => {
        expect(segundosAte('2026-11-05T13:14:32Z', agora)).toBe(872);
        expect(segundosAte('2026-11-05T12:59:00Z', agora)).toBe(0);
    });

    it('mostra o relógio da reserva em minutos e segundos', () => {
        expect(relogio(872)).toBe('14:32');
        expect(relogio(5)).toBe('00:05');
    });

    it('diz na agenda quantos minutos o Pix ainda tem', () => {
        expect(esperaDoPix('2026-11-05T13:11:10Z', agora)).toBe(
            'Aguardando Pix · 12 min',
        );
        expect(esperaDoPix('2026-11-05T12:00:00Z', agora)).toBe('Pix vencido');
        expect(esperaDoPix(null, agora)).toBe('Pix vencido');
    });
});
