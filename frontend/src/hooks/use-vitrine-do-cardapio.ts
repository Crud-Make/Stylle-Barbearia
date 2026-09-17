import { useState } from 'react';
import type { FiltroDoCardapio } from '@/lib/cardapio';
import { abasDoCardapio, filtrarEstilos } from '@/lib/cardapio';
import type { EstiloDeCorteData } from '@/types';

/** Filtro por categoria da vitrine: as abas com contagem e os estilos que aparecem. */
export function useVitrineDoCardapio(estilos: EstiloDeCorteData[]) {
    const [filtro, setFiltro] = useState<FiltroDoCardapio>('todos');

    return {
        abas: abasDoCardapio(estilos),
        filtro,
        setFiltro,
        visiveis: filtrarEstilos(estilos, filtro),
    };
}
