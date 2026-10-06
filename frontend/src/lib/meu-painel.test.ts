import { describe, expect, it } from 'vite-plus/test';
import {
    comparacao,
    diasDoPeriodo,
    pontosDaLinha,
    textosDaFaixa,
} from '@/lib/meu-painel';

describe('comparacao', () => {
    it('diz quantos a mais ou a menos que o período anterior', () => {
        expect(comparacao(8, 6, 'mes')).toBe('2 a mais que no mês passado');
        expect(comparacao(1, 2, 'semana')).toBe(
            '1 a menos que na semana passada',
        );
        expect(comparacao(2, 3, 'dia')).toBe('1 a menos que ontem');
    });

    it('diz quando empatou e não compara com período vazio', () => {
        expect(comparacao(3, 3, 'dia')).toBe('Igual a ontem');
        expect(comparacao(5, 5, 'semana')).toBe('Igual à semana passada');
        expect(comparacao(4, 0, 'mes')).toBeNull();
    });
});

describe('textosDaFaixa', () => {
    it('mostra a faixa atual e quantos faltam para a próxima', () => {
        expect(
            textosDaFaixa({
                periodo: 'mensal',
                atendimentos: 8,
                percentual: '50.00',
                proximoPercentual: '60.00',
                faltam: 22,
            }),
        ).toEqual({
            atual: '8 atendimentos no mês → 50%',
            proxima: 'Faltam 22 para 60%',
        });
    });

    it('avisa a faixa mais alta, no singular e na semana', () => {
        expect(
            textosDaFaixa({
                periodo: 'semanal',
                atendimentos: 1,
                percentual: '62.50',
                proximoPercentual: null,
                faltam: null,
            }),
        ).toEqual({
            atual: '1 atendimento na semana → 62,5%',
            proxima: 'Você está na faixa mais alta',
        });
    });
});

describe('diasDoPeriodo', () => {
    it('preenche com zero os dias sem atendimento e para em hoje', () => {
        expect(
            diasDoPeriodo(
                '2026-10-01',
                '2026-10-31',
                [
                    { data: '2026-10-01', atendimentos: 3 },
                    { data: '2026-10-03', atendimentos: 2 },
                ],
                '2026-10-03',
            ),
        ).toEqual([
            { data: '2026-10-01', valor: 3 },
            { data: '2026-10-02', valor: 0 },
            { data: '2026-10-03', valor: 2 },
        ]);
    });

    it('vai até o fim do período que já terminou', () => {
        expect(
            diasDoPeriodo('2026-09-28', '2026-09-29', [], '2026-10-05'),
        ).toHaveLength(2);
    });
});

describe('pontosDaLinha', () => {
    it('espalha os dias na largura e o valor na altura', () => {
        expect(
            pontosDaLinha([0, 50, 100], 3, { menor: 0, maior: 100 }, 200, 100),
        ).toBe('0,100 100,50 200,0');
    });

    it('desenha no meio quando a escala não varia', () => {
        expect(pontosDaLinha([0], 1, { menor: 0, maior: 0 }, 200, 100)).toBe(
            '0,50',
        );
    });
});
