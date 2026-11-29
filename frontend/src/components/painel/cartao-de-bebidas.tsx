import CartaoDeIndicador from '@/components/painel/cartao-de-indicador';
import CopoDeAgua from '@/components/painel/copo-de-agua';
import { formatarCentavos } from '@/lib/formato';

/** Bebidas do expositor vendidas no dia, com o copo enchendo; o valor só aparece para quem pode ver. */
export default function CartaoDeBebidas({
    quantidade,
    centavos,
}: {
    quantidade: number;
    centavos?: number;
}) {
    return (
        <CartaoDeIndicador
            rotulo="🥤 Bebidas"
            valor={quantidade}
            detalhe={
                centavos === undefined
                    ? 'no dia'
                    : `${formatarCentavos(centavos)} no expositor`
            }
            grafico={<CopoDeAgua quantidade={quantidade} />}
        />
    );
}
