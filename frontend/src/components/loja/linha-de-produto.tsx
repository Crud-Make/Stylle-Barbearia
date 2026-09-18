import LojaController from '@/actions/App/Http/Controllers/Loja/LojaController';
import LinkDeEditar from '@/components/cadastros/link-de-editar';
import Situacao from '@/components/cadastros/situacao';
import { Celula, Linha } from '@/components/cadastros/tabela';
import { formatarCentavos } from '@/lib/formato';
import type { ProdutoDaLojaData } from '@/types';

/** Um produto da loja: preço, comissão, o que vendeu no mês e a situação. */
export default function LinhaDeProduto({
    produto,
    podeGerenciar,
}: {
    produto: ProdutoDaLojaData;
    podeGerenciar: boolean;
}) {
    return (
        <Linha inativa={!produto.ativo}>
            <Celula className="font-medium">{produto.nome}</Celula>
            <Celula className="tabular-nums">
                {formatarCentavos(produto.precoCentavos)}
            </Celula>
            <Celula className="tabular-nums">
                {produto.comissaoPercentual === null ? (
                    <span className="text-muted-foreground">Sem comissão</span>
                ) : (
                    `${Number(produto.comissaoPercentual).toLocaleString('pt-BR')}%`
                )}
            </Celula>
            <Celula className="tabular-nums">
                {produto.vendidosNoMes === 0 ? (
                    <span className="text-muted-foreground">Nenhum</span>
                ) : (
                    `${produto.vendidosNoMes} · ${formatarCentavos(produto.vendidoNoMesCentavos)}`
                )}
            </Celula>
            <Celula>
                <Situacao ativo={produto.ativo} />
            </Celula>
            {podeGerenciar && (
                <LinkDeEditar href={LojaController.edit(produto.id)} />
            )}
        </Linha>
    );
}
