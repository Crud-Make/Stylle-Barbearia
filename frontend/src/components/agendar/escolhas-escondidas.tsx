import type { PedidoDeHorario } from '@/hooks/use-pedido-de-horario';

/** O que foi escolhido nos botões, enviado junto com o formulário. */
export default function EscolhasEscondidas({
    pedido,
    chave,
}: {
    pedido: PedidoDeHorario;
    chave: string;
}) {
    return (
        <>
            <input type="hidden" name="chave_idempotencia" value={chave} />
            <input
                type="hidden"
                name="profissional_id"
                value={pedido.barbeiro ?? ''}
            />
            <input type="hidden" name="data" value={pedido.dia ?? ''} />
            <input type="hidden" name="hora" value={pedido.hora ?? ''} />
            {pedido.servicos.map((id) => (
                <input key={id} type="hidden" name="servicos[]" value={id} />
            ))}
        </>
    );
}
