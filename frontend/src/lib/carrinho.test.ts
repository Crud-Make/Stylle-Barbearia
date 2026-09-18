import { describe, expect, it } from 'vite-plus/test';
import {
    adicionar,
    mudarComissao,
    mudarQuantidade,
    totais,
} from '@/lib/carrinho';
import type { ProdutoDaLojaData } from '@/types';

const minoxidil: ProdutoDaLojaData = {
    id: 'm',
    nome: 'Minoxidil',
    precoCentavos: 8000,
    comissaoPercentual: '33.33',
    ativo: true,
    vendidosNoMes: 0,
    vendidoNoMesCentavos: 0,
    estoque: null,
    estoqueMinimo: 3,
};
const pomada = {
    ...minoxidil,
    id: 'p',
    nome: 'Pomada',
    precoCentavos: 2500,
    comissaoPercentual: null,
};

describe('carrinho', () => {
    it('adds products, merging repeats, and totals value and commission like the server', () => {
        let itens = adicionar([], minoxidil);
        itens = adicionar(itens, pomada);
        itens = adicionar(itens, pomada);

        expect(
            itens.map((i) => [i.produto.id, i.quantidade, i.comissao]),
        ).toEqual([
            ['m', 1, '33,33'],
            ['p', 2, ''],
        ]);
        expect(totais(itens)).toEqual({
            valor: 13000,
            comissao: 2666,
            unidades: 3,
        });
    });

    it('drops a product at zero and lets the commission be changed', () => {
        let itens = adicionar([], minoxidil);
        itens = mudarComissao(itens, 'm', '10');

        expect(totais(itens).comissao).toBe(800);
        expect(mudarQuantidade(itens, 'm', -1)).toEqual([]);
    });

    it('never goes past the counted stock and ignores sold-out products', () => {
        const ultimas = { ...pomada, id: 'u', estoque: 2 };
        let itens = adicionar([], ultimas);
        itens = adicionar(itens, ultimas);
        itens = adicionar(itens, ultimas);

        expect(itens[0].quantidade).toBe(2);
        expect(adicionar([], { ...pomada, estoque: 0 })).toEqual([]);
    });
});
