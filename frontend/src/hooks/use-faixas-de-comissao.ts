import { useState } from 'react';
import type { FaixaComissaoData } from '@/types';

/** Faixa enquanto é editada no formulário: valores em texto e uma chave estável para o React. */
export type FaixaEmEdicao = {
    chave: number;
    a_partir_de: string;
    percentual: string;
};

let proximaChave = 0;

function novaFaixa(a_partir_de = '', percentual = ''): FaixaEmEdicao {
    proximaChave += 1;

    return { chave: proximaChave, a_partir_de, percentual };
}

/**
 * Lista de faixas de comissão do formulário da equipe. Sem regra salva, começa com uma faixa a
 * partir de 0; a última faixa não pode ser removida.
 */
export function useFaixasDeComissao(salvas: FaixaComissaoData[] | null) {
    const [faixas, setFaixas] = useState<FaixaEmEdicao[]>(() =>
        salvas === null
            ? [novaFaixa('0')]
            : salvas.map((faixa) =>
                  novaFaixa(String(faixa.a_partir_de), faixa.percentual),
              ),
    );

    const adicionar = () => setFaixas([...faixas, novaFaixa()]);

    const remover = (chave: number) =>
        setFaixas(faixas.filter((faixa) => faixa.chave !== chave));

    return { faixas, adicionar, remover, podeRemover: faixas.length > 1 };
}
