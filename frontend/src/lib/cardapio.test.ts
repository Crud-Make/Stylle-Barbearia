import { describe, expect, it } from 'vite-plus/test';
import { abasDoCardapio, filtrarEstilos } from '@/lib/cardapio';
import type { EstiloDeCorteData } from '@/types';

function estilo(
    nome: string,
    categoria: EstiloDeCorteData['categoria'],
): EstiloDeCorteData {
    return {
        id: nome,
        nome,
        descricao: null,
        categoria,
        servicoId: 's1',
        servico: 'Corte',
        precoCentavos: 3500,
        duracaoMin: 30,
        fotoUrl: null,
        ativo: true,
    };
}

describe('cardápio de cortes', () => {
    const estilos = [
        estilo('Low fade', 'degrade'),
        estilo('Mid fade', 'degrade'),
        estilo('Social', 'social'),
    ];

    it('filtra pela categoria e "todos" não filtra', () => {
        expect(filtrarEstilos(estilos, 'degrade').map((e) => e.nome)).toEqual([
            'Low fade',
            'Mid fade',
        ]);
        expect(filtrarEstilos(estilos, 'todos')).toHaveLength(3);
        expect(filtrarEstilos(estilos, 'barba')).toEqual([]);
    });

    it('monta as abas só com categorias que têm estilo, na ordem fixa', () => {
        expect(abasDoCardapio(estilos)).toEqual([
            { filtro: 'todos', quantos: 3 },
            { filtro: 'degrade', quantos: 2 },
            { filtro: 'social', quantos: 1 },
        ]);
    });
});
