import { describe, expect, it } from 'vite-plus/test';
import {
    alternarNaLista,
    mascararWhatsapp,
    totalDosServicos,
    trabalhaNoDia,
} from '@/lib/agendar';
import type { ServicoParaMarcarData } from '@/types';

const servicos: ServicoParaMarcarData[] = [
    {
        id: 'a',
        nome: 'Cabelo',
        categoria: 'comum',
        duracaoMin: 30,
        precoCentavos: 3000,
    },
    {
        id: 'b',
        nome: 'Barba',
        categoria: 'comum',
        duracaoMin: 30,
        precoCentavos: 2500,
    },
];

describe('agendar', () => {
    it('sabe se o barbeiro trabalha no dia da semana', () => {
        // 17/09/2026 é quinta (4).
        expect(trabalhaNoDia('2026-09-17', [2, 4])).toBe(true);
        expect(trabalhaNoDia('2026-09-18', [2, 4])).toBe(false);
    });

    it('soma duração e preço só dos escolhidos', () => {
        expect(totalDosServicos(servicos, ['b'])).toEqual({
            duracaoMin: 30,
            precoCentavos: 2500,
        });
        expect(totalDosServicos(servicos, ['a', 'b'])).toEqual({
            duracaoMin: 60,
            precoCentavos: 5500,
        });
        expect(totalDosServicos(servicos, [])).toEqual({
            duracaoMin: 0,
            precoCentavos: 0,
        });
    });

    it('mascara o WhatsApp enquanto digita', () => {
        expect(mascararWhatsapp('')).toBe('');
        expect(mascararWhatsapp('6')).toBe('(6');
        expect(mascararWhatsapp('61999')).toBe('(61) 999');
        expect(mascararWhatsapp('6133334444')).toBe('(61) 3333-4444');
        expect(mascararWhatsapp('61999998888')).toBe('(61) 99999-8888');
        expect(mascararWhatsapp('(61) 99999-88889')).toBe('(61) 99999-8888');
    });

    it('liga e desliga um item da lista', () => {
        expect(alternarNaLista(['a'], 'b')).toEqual(['a', 'b']);
        expect(alternarNaLista(['a', 'b'], 'a')).toEqual(['b']);
    });
});
