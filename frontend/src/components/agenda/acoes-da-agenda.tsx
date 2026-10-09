import { createContext, useContext } from 'react';
import type { HorarioMarcadoData } from '@/types';

/** O que o "⋯" de um horário e o formulário de marcar pedem à página da agenda, que abre os diálogos. */
export type AcoesDaAgenda = {
    trocarCliente: (horario: HorarioMarcadoData) => void;
    /** null para quem não corrige cadastro (o barbeiro): o lápis some. */
    editarCliente: ((clienteId: string) => void) | null;
};

export const AcoesDaAgendaContext = createContext<AcoesDaAgenda | null>(null);

export function useAcoesDaAgenda(): AcoesDaAgenda {
    const acoes = useContext(AcoesDaAgendaContext);

    if (acoes === null) {
        throw new Error('useAcoesDaAgenda fora da página da agenda.');
    }

    return acoes;
}
