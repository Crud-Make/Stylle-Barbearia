import { router } from '@inertiajs/react';
import { useState } from 'react';
import { toast } from 'sonner';
import RemarcacaoController from '@/actions/App/Http/Controllers/Agenda/RemarcacaoController';

export type ArrasteDeHorario = {
    /** Horário sendo arrastado agora; as faixas embaixo dele viram alvo para soltar. */
    arrastando: string | null;
    comecar: (horarioId: string) => void;
    terminar: () => void;
    soltar: (horarioId: string, barbeiroId: string, hora: string) => void;
};

/** Arrastar um cliente na grade para outra vaga: o servidor confere se cabe e devolve o erro em "hora". */
export function useArrasteDeHorario(data: string): ArrasteDeHorario {
    const [arrastando, setArrastando] = useState<string | null>(null);

    function soltar(horarioId: string, barbeiroId: string, hora: string) {
        setArrastando(null);
        router.put(
            RemarcacaoController.update.url(horarioId),
            { profissional_id: barbeiroId, data, hora },
            {
                preserveScroll: true,
                onError: (erros) =>
                    toast.error(
                        erros.hora ??
                            erros.profissional_id ??
                            'Não deu para remarcar.',
                    ),
            },
        );
    }

    return {
        arrastando,
        // Fora do evento de arraste: mudar o DOM no dragstart cancela o arraste no Chrome.
        comecar: (id) => setTimeout(() => setArrastando(id), 0),
        terminar: () => setArrastando(null),
        soltar,
    };
}
