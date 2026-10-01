import { router } from '@inertiajs/react';
import { useState } from 'react';
import { hojeIso } from '@/lib/datas';

/**
 * Qual produto da loja está com o modal de vendas aberto. Abrir ou trocar o mês pede a prop
 * opcional `vendasDoProduto` ao servidor (recarga parcial, ?produto=<id>&mes=AAAA-MM).
 */
export function useVendasDoProduto() {
    const [produtoId, setProdutoId] = useState<string | null>(null);
    const [carregando, setCarregando] = useState(false);

    function carregar(produto: string, mes: string) {
        setProdutoId(produto);
        setCarregando(true);
        router.reload({
            only: ['vendasDoProduto'],
            data: { produto, mes },
            onFinish: () => setCarregando(false),
        });
    }

    return {
        produtoId,
        carregando,
        abrir: (produto: string) => carregar(produto, hojeIso().slice(0, 7)),
        trocarMes: (mes: string) => {
            if (produtoId !== null) {
                carregar(produtoId, mes);
            }
        },
        fechar: () => setProdutoId(null),
    };
}
