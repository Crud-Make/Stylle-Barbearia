import { percentualDoTexto } from '@/schemas/loja/produto';
import type { ProdutoDaLojaData } from '@/types';

/** Um produto no carrinho da loja, com a comissão como está digitada ("33,33"; vazio = sem). */
export type ItemNoCarrinho = {
    produto: ProdutoDaLojaData;
    quantidade: number;
    comissao: string;
};

/** Comissão do cadastro como se digita: "33.33" → "33,33"; sem comissão → "". */
function comissaoDoCadastro(produto: ProdutoDaLojaData): string {
    return produto.comissaoPercentual === null
        ? ''
        : Number(produto.comissaoPercentual).toLocaleString('pt-BR');
}

/** Quantas unidades dá para pôr no carrinho: o estoque contado, ou até 99 sem contagem. */
export function limiteDoProduto(produto: ProdutoDaLojaData): number {
    return produto.estoque === null ? 99 : Math.min(99, produto.estoque);
}

/** Põe o produto no carrinho, ou soma mais uma unidade se ele já está lá; esgotado não entra. */
export function adicionar(
    itens: ItemNoCarrinho[],
    produto: ProdutoDaLojaData,
): ItemNoCarrinho[] {
    if (limiteDoProduto(produto) === 0) {
        return itens;
    }

    return itens.some((i) => i.produto.id === produto.id)
        ? mudarQuantidade(itens, produto.id, 1)
        : [
              ...itens,
              { produto, quantidade: 1, comissao: comissaoDoCadastro(produto) },
          ];
}

/** Soma ou tira unidades, sem passar do estoque; chegando a zero, o produto sai do carrinho. */
export function mudarQuantidade(
    itens: ItemNoCarrinho[],
    produtoId: string,
    delta: number,
): ItemNoCarrinho[] {
    return itens
        .map((i) =>
            i.produto.id === produtoId
                ? {
                      ...i,
                      quantidade: Math.min(
                          limiteDoProduto(i.produto),
                          i.quantidade + delta,
                      ),
                  }
                : i,
        )
        .filter((i) => i.quantidade > 0);
}

export function mudarComissao(
    itens: ItemNoCarrinho[],
    produtoId: string,
    comissao: string,
): ItemNoCarrinho[] {
    return itens.map((i) =>
        i.produto.id === produtoId ? { ...i, comissao } : i,
    );
}

export function valorDoItem(item: ItemNoCarrinho): number {
    return item.produto.precoCentavos * item.quantidade;
}

/** Comissão do item em centavos, arredondada como o servidor faz. */
export function comissaoDoItem(item: ItemNoCarrinho): number {
    return Math.round(
        (valorDoItem(item) * (percentualDoTexto(item.comissao) ?? 0)) / 100,
    );
}

export function totais(itens: ItemNoCarrinho[]): {
    valor: number;
    comissao: number;
    unidades: number;
} {
    return itens.reduce(
        (soma, i) => ({
            valor: soma.valor + valorDoItem(i),
            comissao: soma.comissao + comissaoDoItem(i),
            unidades: soma.unidades + i.quantidade,
        }),
        { valor: 0, comissao: 0, unidades: 0 },
    );
}
