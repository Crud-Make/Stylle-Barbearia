import { router } from '@inertiajs/react';
import { useEffect, useState } from 'react';
import { alternarNaLista } from '@/lib/agendar';

export type PedidoDeHorario = {
    barbeiro: string | null;
    servicos: string[];
    dia: string | null;
    hora: string | null;
};

const vazio: PedidoDeHorario = {
    barbeiro: null,
    servicos: [],
    dia: null,
    hora: null,
};

/**
 * O que o cliente já escolheu no link. Com barbeiro, serviços e dia escolhidos, pede ao servidor
 * só a prop "horarios"; trocar qualquer um deles apaga a hora escolhida.
 */
export function usePedidoDeHorario() {
    const [pedido, setPedido] = useState<PedidoDeHorario>(vazio);
    const [carregando, setCarregando] = useState(false);
    const { barbeiro, dia, servicos } = pedido;
    const completo = barbeiro !== null && dia !== null && servicos.length > 0;

    useEffect(() => {
        if (!completo) {
            return;
        }

        router.reload({
            only: ['horarios'],
            data: { barbeiro, dia, servicos },
            onStart: () => setCarregando(true),
            onFinish: () => setCarregando(false),
        });
    }, [completo, barbeiro, dia, servicos]);

    const mudar = (mudanca: Partial<PedidoDeHorario>) =>
        setPedido((atual) => ({ ...atual, hora: null, ...mudanca }));

    return {
        pedido,
        completo,
        carregando,
        escolherBarbeiro: (id: string) => mudar({ barbeiro: id, dia: null }),
        alternarServico: (id: string) =>
            setPedido((atual) => ({
                ...atual,
                hora: null,
                servicos: alternarNaLista(atual.servicos, id),
            })),
        escolherDia: (iso: string) => mudar({ dia: iso }),
        escolherHora: (hora: string) =>
            setPedido((atual) => ({ ...atual, hora })),
        recomecar: () => setPedido(vazio),
    };
}
