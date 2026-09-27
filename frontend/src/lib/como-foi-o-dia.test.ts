import { describe, expect, it } from 'vite-plus/test';
import {
    contraASemanaPassada,
    diaDaSemana,
    recordeDoDia,
    sequenciaDoDia,
    situacaoDaMeta,
} from '@/lib/como-foi-o-dia';
import type { ComoFoiODiaData } from '@/types';

const sabado: ComoFoiODiaData = {
    data: '2026-09-26',
    atendimentos: 16,
    faturamentoCentavos: 64000,
    diferencaParaSemanaPassada: 1,
    recorde: 'dia_da_semana',
    meta: 300,
    realizadosNaMeta: 124,
    sequencia: 3,
};

describe('como foi o dia', () => {
    it('lê o dia da semana da data do servidor', () => {
        expect(diaDaSemana('2026-09-26')).toBe('sábado');
        expect(diaDaSemana('2026-09-27')).toBe('domingo');
        expect(diaDaSemana('2026-09-28')).toBe('segunda');
    });

    it('compara com o mesmo dia da semana passada, no gênero do dia', () => {
        expect(contraASemanaPassada(1, '2026-09-26')).toBe(
            '1 a mais que no sábado passado',
        );
        expect(contraASemanaPassada(-5, '2026-09-28')).toBe(
            '5 a menos que na segunda passada',
        );
        expect(contraASemanaPassada(0, '2026-09-26')).toBe(
            'Igual ao sábado passado',
        );
        expect(contraASemanaPassada(0, '2026-09-25')).toBe(
            'Igual à sexta passada',
        );
        expect(contraASemanaPassada(null, '2026-09-26')).toBeNull();
    });

    it('diz o recorde do dia', () => {
        expect(recordeDoDia(sabado)).toBe('🔥 Melhor sábado do mês');
        expect(recordeDoDia({ ...sabado, recorde: 'mes' })).toBe(
            '🏆 Melhor dia do mês',
        );
        expect(recordeDoDia({ ...sabado, recorde: null })).toBeNull();
    });

    it('mostra quanto falta para a meta ou que ela foi batida', () => {
        expect(situacaoDaMeta(sabado)).toBe(
            'Faltam 176 para a meta: 124 de 300',
        );
        expect(situacaoDaMeta({ ...sabado, realizadosNaMeta: 312 })).toBe(
            '🎉 Meta batida: 312 de 300',
        );
        expect(situacaoDaMeta({ ...sabado, meta: null })).toBeNull();
    });

    it('só mostra a sequência a partir de 2 dias', () => {
        expect(sequenciaDoDia(3)).toBe('🔥 3 dias seguidos no ritmo da meta');
        expect(sequenciaDoDia(1)).toBeNull();
    });
});
