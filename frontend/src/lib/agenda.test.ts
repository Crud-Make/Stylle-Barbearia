import { describe, expect, it } from 'vite-plus/test';
import {
    faixaDoDia,
    faixas,
    horariosVisiveis,
    lugarNaGrade,
    paraHora,
    paraMinutos,
    primeiraVaga,
    proximaFaixa,
    situacaoDaFaixa,
    vagasLivres,
} from '@/lib/agenda';
import { filtrarClientes, formatarDuracao } from '@/lib/busca';
import type { BarbeiroNaAgendaData, HorarioMarcadoData } from '@/types';

const neto: BarbeiroNaAgendaData = {
    id: '1',
    nome: 'Neto',
    inicio: '09:00',
    fim: '12:00',
    fotoUrl: null,
};
const folga = { ...neto, id: '2', inicio: null, fim: null };

function horario(
    inicio: string,
    fim: string,
    status: HorarioMarcadoData['status'] = 'agendado',
): HorarioMarcadoData {
    return {
        id: inicio + status,
        profissionalId: '1',
        inicio,
        fim,
        status,
        clienteId: '1',
        cliente: 'Rikelme',
        telefone: null,
        aniversarioNaSemana: false,
        servicos: 'Cabelo',
        observacao: null,
        corte: null,
        corteFotoUrl: null,
        origem: 'balcao',
        pagoNoLink: false,
        reservadoAte: null,
    };
}

describe('agenda', () => {
    it('converts hours and spans the working day', () => {
        expect(paraMinutos('09:30')).toBe(570);
        expect(paraHora(570)).toBe('09:30');
        expect(faixaDoDia([neto, folga])).toEqual({ inicio: 540, fim: 720 });
        expect(faixaDoDia([folga])).toBeNull();
        expect(faixas(540, 630)).toEqual([540, 555, 570, 585, 600, 615]);
    });

    it('tells shift and free slots apart, with no fixed lunch', () => {
        expect(situacaoDaFaixa(neto, 510)).toBe('fora');
        expect(situacaoDaFaixa(neto, 540)).toBe('livre');
        expect(situacaoDaFaixa(neto, 600)).toBe('livre');
        expect(situacaoDaFaixa(neto, 720)).toBe('fora');
        expect(situacaoDaFaixa(folga, 600)).toBe('fora');
    });

    it('does not offer the slot held waiting for the link Pix', () => {
        const marcados = [horario('09:00', '11:45', 'aguardando_pagamento')];

        expect(vagasLivres(neto, marcados).map(paraHora)).not.toContain(
            '09:00',
        );
        expect(vagasLivres(neto, marcados).map(paraHora)).toContain('11:45');
    });

    it('lists free slots skipping booked ones but not cancelled or missed', () => {
        const marcados = [
            horario('09:00', '09:45'),
            horario('11:00', '11:30', 'faltou'),
        ];

        expect(vagasLivres(neto, marcados).map(paraHora)).toEqual([
            '09:45',
            '10:00',
            '10:15',
            '10:30',
            '10:45',
            '11:00',
            '11:15',
            '11:30',
            '11:45',
        ]);
        expect(vagasLivres(folga, marcados)).toEqual([]);
    });

    it('places appointments on grid rows and hides a no-show under a new booking', () => {
        expect(lugarNaGrade(540, horario('09:00', '09:45'))).toEqual({
            linha: 0,
            faixas: 3,
        });
        expect(lugarNaGrade(540, horario('10:15', '10:30'))).toEqual({
            linha: 5,
            faixas: 1,
        });

        const falta = horario('11:00', '11:30', 'faltou');
        const novo = horario('11:00', '11:30');
        expect(horariosVisiveis([falta, novo])).toEqual([novo]);
        expect(horariosVisiveis([falta])).toEqual([falta]);
    });

    it('finds clients by name without accents or phone digits and formats durations', () => {
        const clientes = [
            { nome: 'João Pedro', telefone: '+5561999998888' },
            { nome: 'Rikelme', telefone: null },
        ];

        expect(filtrarClientes(clientes, 'joao')).toEqual([clientes[0]]);
        expect(filtrarClientes(clientes, '99999')).toEqual([clientes[0]]);
        expect(filtrarClientes(clientes, '061 9999-8888')).toEqual([
            clientes[0],
        ]);
        expect(filtrarClientes(clientes, '  ')).toEqual([]);
        expect(formatarDuracao(45)).toBe('45 min');
        expect(formatarDuracao(90)).toBe('1h30');
        expect(formatarDuracao(120)).toBe('2h');
    });

    it('finds the earliest free slot across barbers for a walk-in', () => {
        const eduardo = {
            ...neto,
            id: '3',
            inicio: '08:30',
        };
        const marcados = [horario('09:00', '09:30')];

        expect(primeiraVaga([neto, eduardo], marcados)).toEqual({
            barbeiroId: '3',
            hora: '08:30',
        });
        expect(primeiraVaga([neto, eduardo], marcados, 570)).toEqual({
            barbeiroId: '1',
            hora: '09:30',
        });
        expect(primeiraVaga([neto, eduardo, folga], marcados, 720)).toBeNull();
        expect(proximaFaixa(845)).toBe(855);
        expect(proximaFaixa(870)).toBe(870);
    });
});
