import { describe, expect, it } from 'vite-plus/test';
import {
    diaParado,
    maiorDistancia,
    mesDaComparacao,
    saiuNoDia,
    variacao,
} from '@/lib/financeiro';
import type { DiaDoFinanceiroData } from '@/types';

const dia: DiaDoFinanceiroData = {
    data: '2026-09-02',
    atendimentos: 1,
    infantis: 0,
    servicosCentavos: 3000,
    caixinhaCentavos: 1000,
    vendasCentavos: 2500,
    entradasCentavos: 6500,
    comissoesCentavos: 2300,
    saidasCentavos: 2000,
    lucroCentavos: 1200,
    caixa: 'fechado',
};

describe('financeiro', () => {
    it('compares with the previous month only when there is a positive base', () => {
        expect(variacao(11200, 10000)).toBe(12);
        expect(variacao(9500, 10000)).toBe(-5);
        expect(variacao(5000, 0)).toBeNull();
        expect(variacao(5000, -2000)).toBeNull();
    });

    it('adds commissions and cash outflows as what left the day', () => {
        expect(saiuNoDia(dia)).toBe(4300);
    });

    it('uses the farthest value from zero as the shared scale', () => {
        expect(maiorDistancia([1200, -4500, 300])).toBe(4500);
        expect(maiorDistancia([])).toBe(0);
    });

    it('treats a day without cash register and without movement as stopped', () => {
        const vazio = {
            ...dia,
            entradasCentavos: 0,
            comissoesCentavos: 0,
            saidasCentavos: 0,
            caixa: null,
        };

        expect(diaParado(vazio)).toBe(true);
        expect(diaParado(dia)).toBe(false);
        expect(diaParado({ ...vazio, caixa: 'aberto' })).toBe(false);
    });

    it('names the previous month, with the cut day when it is only a stretch', () => {
        expect(mesDaComparacao('2026-08', '2026-08-31')).toBe('agosto');
        expect(mesDaComparacao('2026-08', '2026-08-16')).toBe(
            'agosto (até 16/08)',
        );
        expect(mesDaComparacao('2026-02', '2026-02-28')).toBe('fevereiro');
    });
});
