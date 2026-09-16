import { describe, expect, it } from 'vite-plus/test';
import {
    faixaDoDia,
    faixaLivreNaJornada,
    faixas,
    filtrarClientes,
    formatarDuracao,
    paraHora,
    paraMinutos,
    posicaoNaGrade,
} from '@/lib/agenda';
import type { BarbeiroNaAgendaData } from '@/types';

const eduardo: BarbeiroNaAgendaData = {
    id: '1',
    nome: 'Eduardo',
    inicio: '09:00',
    fim: '19:00',
    almocoInicio: '12:00',
    almocoFim: '13:00',
};
const neto = { ...eduardo, id: '2', inicio: '08:00', fim: '17:00' };
const folga = { ...eduardo, id: '3', inicio: null, fim: null };

describe('agenda', () => {
    it('converts between hours and minutes', () => {
        expect(paraMinutos('09:30')).toBe(570);
        expect(paraHora(570)).toBe('09:30');
    });

    it('spans the day from the earliest start to the latest end', () => {
        expect(faixaDoDia([eduardo, neto, folga])).toEqual({
            inicio: 480,
            fim: 1140,
        });
        expect(faixaDoDia([folga])).toBeNull();
        expect(faixas(540, 630)).toEqual([540, 570, 600]);
    });

    it('offers only slots inside the shift and outside lunch', () => {
        expect(faixaLivreNaJornada(eduardo, 540)).toBe(true);
        expect(faixaLivreNaJornada(eduardo, 510)).toBe(false);
        expect(faixaLivreNaJornada(eduardo, 720)).toBe(false);
        expect(faixaLivreNaJornada(eduardo, 1110)).toBe(true);
        expect(faixaLivreNaJornada(eduardo, 1140)).toBe(false);
        expect(faixaLivreNaJornada(folga, 600)).toBe(false);
    });

    it('positions an appointment and formats durations', () => {
        expect(posicaoNaGrade(540, '10:00', '11:30')).toEqual({
            top: 88,
            height: 132,
        });
        expect(formatarDuracao(45)).toBe('45 min');
        expect(formatarDuracao(90)).toBe('1h30');
        expect(formatarDuracao(120)).toBe('2h');
    });

    it('finds clients by name without accents or by phone digits', () => {
        const clientes = [
            { nome: 'João Pedro', telefone: '+5561999998888' },
            { nome: 'Rikelme', telefone: null },
        ];

        expect(filtrarClientes(clientes, 'joao')).toEqual([clientes[0]]);
        expect(filtrarClientes(clientes, '99999')).toEqual([clientes[0]]);
        expect(filtrarClientes(clientes, '  ')).toEqual([]);
    });
});
