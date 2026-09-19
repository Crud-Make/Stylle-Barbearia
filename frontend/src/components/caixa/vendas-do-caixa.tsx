import VenderCombo from '@/components/combos/vender-combo';
import VenderBebida from '@/components/expositor/vender-bebida';
import VenderProduto from '@/components/loja/vender-produto';
import type {
    BebidaDoExpositorData,
    ComboData,
    OpcaoDeClienteData,
    OpcoesDaLojaData,
} from '@/types';

/** Botões de venda do caixa aberto: bebida do expositor, produto da loja e combo do Clube de Vantagens. */
export default function VendasDoCaixa({
    caixaId,
    bebidas,
    loja,
    combos,
    clientes,
}: {
    caixaId: string;
    bebidas: BebidaDoExpositorData[] | null;
    loja: OpcoesDaLojaData | null;
    combos: ComboData[] | null;
    clientes: OpcaoDeClienteData[];
}) {
    return (
        <>
            {bebidas !== null && bebidas.length > 0 && (
                <VenderBebida caixaId={caixaId} bebidas={bebidas} />
            )}
            {loja !== null && loja.produtos.length > 0 && (
                <VenderProduto
                    caixaId={caixaId}
                    loja={loja}
                    clientes={clientes}
                />
            )}
            {loja !== null && combos !== null && combos.length > 0 && (
                <VenderCombo
                    caixaId={caixaId}
                    combos={combos}
                    clientes={clientes}
                    vendedores={loja.vendedores}
                />
            )}
        </>
    );
}
