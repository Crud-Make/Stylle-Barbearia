import type { CategoriaDeCorte, EstiloDeCorteData } from '@/types';

export const categoriasDeCorte = [
    'degrade',
    'social',
    'moderno',
    'infantil',
    'barba',
] as const satisfies readonly CategoriaDeCorte[];

export const nomesDeCategoriaDeCorte: Record<CategoriaDeCorte, string> = {
    degrade: 'Degradê',
    social: 'Social',
    moderno: 'Moderno',
    infantil: 'Infantil',
    barba: 'Barba',
};

export type FiltroDoCardapio = CategoriaDeCorte | 'todos';

/** Estilos da categoria escolhida ("todos" não filtra), na ordem que vieram do servidor. */
export function filtrarEstilos(
    estilos: EstiloDeCorteData[],
    filtro: FiltroDoCardapio,
): EstiloDeCorteData[] {
    return filtro === 'todos'
        ? estilos
        : estilos.filter((estilo) => estilo.categoria === filtro);
}

/** Abas do filtro: "todos" e só as categorias que têm algum estilo, com a contagem de cada uma. */
export function abasDoCardapio(
    estilos: EstiloDeCorteData[],
): { filtro: FiltroDoCardapio; quantos: number }[] {
    const usadas = categoriasDeCorte
        .map((categoria) => ({
            filtro: categoria as FiltroDoCardapio,
            quantos: filtrarEstilos(estilos, categoria).length,
        }))
        .filter((aba) => aba.quantos > 0);

    return [{ filtro: 'todos', quantos: estilos.length }, ...usadas];
}
