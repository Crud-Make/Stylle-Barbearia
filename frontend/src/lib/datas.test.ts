import { describe, expect, it } from 'vite-plus/test';
import {
    formatarDiaCurto,
    hojeIso,
    minutoDoDia,
    paraData,
    paraIso,
    partesDoDia,
    somarDias,
} from '@/lib/datas';
import { formatarDiaMes, formatarMes, somarMeses } from '@/lib/datas';

describe('datas no fuso da barbearia', () => {
    it('hoje e o minuto do dia seguem Brasília, não o UTC do aparelho', () => {
        const meiaNoiteEmUtc = new Date('2026-09-17T02:30:00Z');

        expect(hojeIso(meiaNoiteEmUtc)).toBe('2026-09-16');
        expect(minutoDoDia(meiaNoiteEmUtc)).toBe(23 * 60 + 30);
        expect(minutoDoDia(new Date('2026-09-16T03:05:00Z'))).toBe(5);
    });

    it('soma dias atravessando mês e ano', () => {
        expect(somarDias('2026-09-30', 1)).toBe('2026-10-01');
        expect(somarDias('2027-01-01', -1)).toBe('2026-12-31');
    });

    it('ida e volta entre ISO e a data do calendário não muda o dia', () => {
        expect(paraIso(paraData('2026-02-28'))).toBe('2026-02-28');
    });

    it('formata o dia para a faixa da semana e o botão do calendário', () => {
        expect(partesDoDia('2026-09-16')).toEqual({ semana: 'qua', dia: '16' });
        expect(formatarDiaCurto('2026-09-16')).toBe('16 de set.');
    });
});

describe('formatarDiaMes', () => {
    it('shows day and month with two digits', () => {
        expect(formatarDiaMes('2026-09-07')).toBe('07/09');
    });
});

describe('somarMeses', () => {
    it('walks months across the year', () => {
        expect(somarMeses('2026-09', 1)).toBe('2026-10');
        expect(somarMeses('2026-12', 1)).toBe('2027-01');
        expect(somarMeses('2026-01', -1)).toBe('2025-12');
    });
});

describe('formatarMes', () => {
    it('writes the month in full, capitalized', () => {
        expect(formatarMes('2026-09')).toBe('Setembro de 2026');
    });
});
