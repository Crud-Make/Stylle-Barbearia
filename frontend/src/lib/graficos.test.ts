import { describe, expect, it } from 'vite-plus/test';
import {
    alturaDaBarra,
    corDaForma,
    diaEMes,
    diasDoBarbeiro,
    faixaPorExtenso,
    larguraDaParte,
    rotuloDaFaixa,
    tomDoMapa,
    tonsDoMapa,
    ultimosDias,
} from '@/lib/graficos';

describe('alturaDaBarra', () => {
    it('mede a barra contra o dia mais cheio', () => {
        expect(alturaDaBarra(34, 34, 180)).toBe(180);
        expect(alturaDaBarra(17, 34, 180)).toBe(90);
    });

    it('deixa um risco de 3 px no dia parado, em vez de sumir', () => {
        expect(alturaDaBarra(0, 34, 180)).toBe(3);
        expect(alturaDaBarra(1, 400, 180)).toBe(3);
    });

    it('não divide por zero quando não houve nenhum corte no período', () => {
        expect(alturaDaBarra(0, 0, 180)).toBe(3);
    });
});

describe('tomDoMapa', () => {
    it('escurece conforme a faixa enche', () => {
        expect(tomDoMapa(0, 26)).toBe(0);
        expect(tomDoMapa(26, 26)).toBe(tonsDoMapa.length - 1);
        expect(tomDoMapa(13, 26)).toBe(2);
    });

    it('trata o mapa vazio como o tom mais claro', () => {
        expect(tomDoMapa(0, 0)).toBe(0);
    });
});

describe('larguraDaParte', () => {
    it('dá a fatia em porcentagem', () => {
        expect(larguraDaParte(25, 100)).toBe('25%');
        expect(larguraDaParte(1, 8)).toBe('12.5%');
    });

    it('devolve 0% quando o dia não teve movimento', () => {
        expect(larguraDaParte(0, 0)).toBe('0%');
    });
});

describe('rótulos', () => {
    it('mostra a data como dia e mês', () => {
        expect(diaEMes('2026-09-19')).toBe('19/09');
    });

    it('mostra a faixa pela hora em que começa', () => {
        expect(rotuloDaFaixa(8)).toBe('8h');
        expect(rotuloDaFaixa(18)).toBe('18h');
    });

    it('diz a faixa inteira no balão, para ninguém achar que é só uma hora', () => {
        expect(faixaPorExtenso(8)).toBe('8h às 10h');
        expect(faixaPorExtenso(18)).toBe('18h às 20h');
    });
});

describe('ultimosDias', () => {
    it('anda para trás a partir do dia pedido, do mais antigo ao mais novo', () => {
        expect(ultimosDias('2026-09-19', 3)).toEqual([
            '2026-09-17',
            '2026-09-18',
            '2026-09-19',
        ]);
    });

    it('atravessa a virada do mês', () => {
        expect(ultimosDias('2026-10-02', 3)).toEqual([
            '2026-09-30',
            '2026-10-01',
            '2026-10-02',
        ]);
    });
});

describe('diasDoBarbeiro', () => {
    const pontos = [
        { profissionalId: 'luan', data: '2026-09-18', atendimentos: 7 },
        { profissionalId: 'luan', data: '2026-09-19', atendimentos: 4 },
        { profissionalId: 'neto', data: '2026-09-19', atendimentos: 2 },
    ];

    it('completa com zero o dia em que o barbeiro não atendeu', () => {
        expect(diasDoBarbeiro(pontos, 'luan', '2026-09-19', 3)).toEqual([
            { data: '2026-09-17', valor: 0 },
            { data: '2026-09-18', valor: 7 },
            { data: '2026-09-19', valor: 4 },
        ]);
    });

    it('não mistura os cortes de um barbeiro com os do outro', () => {
        expect(diasDoBarbeiro(pontos, 'neto', '2026-09-19', 2)).toEqual([
            { data: '2026-09-18', valor: 0 },
            { data: '2026-09-19', valor: 2 },
        ]);
    });

    it('devolve tudo zerado para quem não aparece na lista', () => {
        const serie = diasDoBarbeiro(pontos, 'ariele', '2026-09-19', 2);

        expect(serie.every((dia) => dia.valor === 0)).toBe(true);
    });
});

describe('cores', () => {
    it('dá uma cor fixa a cada forma de pagamento, sem repetir', () => {
        const cores = Object.values(corDaForma);

        expect(new Set(cores).size).toBe(cores.length);
        expect(corDaForma.pix).toBe('#2a78d6');
    });
});
