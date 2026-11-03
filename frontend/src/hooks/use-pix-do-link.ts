import { useEffect, useState } from 'react';
import PixDoLinkController from '@/actions/App/Http/Controllers/Agendar/PixDoLinkController';
import { segundosAte } from '@/lib/pix';
import type { PixDoLinkData, StatusPagamento } from '@/types';

/** Situações em que a tela para de consultar: o Pix caiu, venceu ou não saiu. */
const FINAIS: StatusPagamento[] = [
    'pago',
    'expirado',
    'pago_sem_horario',
    'falhou',
];

/**
 * O Pix do horário guardado: consulta o servidor de 3 em 3 segundos até o pagamento cair ou o prazo
 * vencer, e conta os segundos que faltam. Sem rede, só tenta de novo na próxima volta.
 */
export function usePixDoLink(inicial: PixDoLinkData) {
    const [pix, setPix] = useState(inicial);
    const [segundos, setSegundos] = useState(() =>
        segundosAte(inicial.expiraEm),
    );
    const terminou = FINAIS.includes(pix.status);

    useEffect(() => {
        if (terminou) {
            return;
        }

        const consulta = window.setInterval(() => {
            fetch(PixDoLinkController.show.url(pix.id), {
                headers: { Accept: 'application/json' },
            })
                .then((resposta) => (resposta.ok ? resposta.json() : null))
                .then((novo: PixDoLinkData | null) => novo && setPix(novo))
                .catch(() => undefined);
        }, 3000);
        const relogio = window.setInterval(
            () => setSegundos(segundosAte(pix.expiraEm)),
            1000,
        );

        return () => {
            window.clearInterval(consulta);
            window.clearInterval(relogio);
        };
    }, [pix.id, pix.expiraEm, terminou]);

    return { pix, segundos };
}
