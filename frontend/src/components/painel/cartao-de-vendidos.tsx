import CartaoDeIndicador from '@/components/painel/cartao-de-indicador';
import { formatarCentavos } from '@/lib/formato';

/** Unidades vendidas no dia (produtos da loja ou bebidas); o valor só aparece para quem pode ver. */
export default function CartaoDeVendidos({
    rotulo,
    quantidade,
    centavos,
    onde,
}: {
    rotulo: string;
    quantidade: number;
    centavos?: number;
    onde: string;
}) {
    return (
        <CartaoDeIndicador
            rotulo={rotulo}
            valor={quantidade}
            detalhe={
                centavos === undefined
                    ? 'no dia'
                    : `${formatarCentavos(centavos)} ${onde}`
            }
        />
    );
}
