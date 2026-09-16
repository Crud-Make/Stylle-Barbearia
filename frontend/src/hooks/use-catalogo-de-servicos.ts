import { useState } from 'react';
import type { CategoriaServico, ServicoData } from '@/types';

export type FiltroDeCategoria = CategoriaServico | 'todas';

export const ordemDasCategorias: readonly CategoriaServico[] = [
    'comum',
    'extra',
    'combo',
];

export type ResumoDoCatalogo = {
    ativos: number;
    total: number;
    precoMedio: number | null;
    menorPreco: number | null;
    maiorPreco: number | null;
};

export type GrupoDeServicos = {
    categoria: CategoriaServico;
    servicos: ServicoData[];
    inativosEscondidos: number;
};

/** Números do topo, sempre sobre os serviços ativos. */
function resumir(servicos: ServicoData[]): ResumoDoCatalogo {
    const precos = servicos
        .filter((servico) => servico.ativo)
        .map((servico) => Number(servico.preco));
    const vazio = precos.length === 0;

    return {
        ativos: precos.length,
        total: servicos.length,
        precoMedio: vazio
            ? null
            : precos.reduce((soma, preco) => soma + preco, 0) / precos.length,
        menorPreco: vazio ? null : Math.min(...precos),
        maiorPreco: vazio ? null : Math.max(...precos),
    };
}

/**
 * Estado da tela de serviços (categoria escolhida e se mostra os inativos) e o catálogo já
 * agrupado por categoria. Tudo no cliente: a lista inteira já vem do servidor.
 */
export function useCatalogoDeServicos(servicos: ServicoData[]) {
    const [categoria, setCategoria] = useState<FiltroDeCategoria>('todas');
    const [mostrarInativos, setMostrarInativos] = useState(false);

    const grupos: GrupoDeServicos[] = ordemDasCategorias
        .filter((opcao) => categoria === 'todas' || categoria === opcao)
        .map((opcao) => {
            const daCategoria = servicos.filter(
                (servico) => servico.categoria === opcao,
            );
            const visiveis = daCategoria.filter(
                (servico) => mostrarInativos || servico.ativo,
            );

            return {
                categoria: opcao,
                servicos: visiveis,
                inativosEscondidos: daCategoria.length - visiveis.length,
            };
        });

    const contagemPorCategoria = (opcao: FiltroDeCategoria): number =>
        servicos.filter(
            (servico) =>
                (opcao === 'todas' || servico.categoria === opcao) &&
                (mostrarInativos || servico.ativo),
        ).length;

    return {
        categoria,
        setCategoria,
        mostrarInativos,
        setMostrarInativos,
        grupos,
        contagemPorCategoria,
        inativos: servicos.filter((servico) => !servico.ativo).length,
        resumo: resumir(servicos),
    };
}
