import CaixaDeMarcacao from '@/components/cadastros/caixa-de-marcacao';
import Campo from '@/components/cadastros/campo';
import CampoDeReais from '@/components/caixa/campo-de-reais';
import { Input } from '@/components/ui/input';
import { textoDeCentavos } from '@/lib/reais-digitados';
import type { ProdutoDaLojaData } from '@/types';

/** Dados do produto da loja: nome, preço, comissão de quem vende, estoque mínimo e situação. */
export default function CamposDoProduto({
    produto,
    erros,
}: {
    produto: ProdutoDaLojaData | null;
    erros: Record<string, string | undefined>;
}) {
    return (
        <>
            <Campo id="nome" rotulo="Nome" erro={erros.nome}>
                <Input
                    id="nome"
                    name="nome"
                    defaultValue={produto?.nome}
                    placeholder="Ex.: Pomada grande"
                    required
                    autoFocus
                />
            </Campo>

            <div className="grid gap-6 sm:grid-cols-2">
                <CampoDeReais
                    id="preco"
                    rotulo="Preço"
                    obrigatorio
                    valorInicial={
                        produto === null
                            ? undefined
                            : textoDeCentavos(produto.precoCentavos)
                    }
                    erro={erros.preco}
                />
                <Campo
                    id="comissao_percentual"
                    rotulo="Comissão de quem vende (%)"
                    dica="Vazio: sem comissão. Dá para ajustar na hora da venda."
                    erro={erros.comissao_percentual}
                >
                    <Input
                        id="comissao_percentual"
                        name="comissao_percentual"
                        inputMode="decimal"
                        placeholder="Ex.: 20"
                        defaultValue={
                            produto?.comissaoPercentual?.replace('.', ',') ?? ''
                        }
                        className="tabular-nums"
                    />
                </Campo>
            </div>

            <Campo
                id="estoque_minimo"
                rotulo="Estoque mínimo"
                dica="No mínimo ou abaixo, o produto aparece como acabando."
                erro={erros.estoque_minimo}
            >
                <Input
                    id="estoque_minimo"
                    name="estoque_minimo"
                    type="number"
                    inputMode="numeric"
                    min={0}
                    defaultValue={produto?.estoqueMinimo ?? 3}
                    className="w-32 tabular-nums"
                />
            </Campo>

            <CaixaDeMarcacao
                id="ativo"
                rotulo="Ativo (aparece para vender no caixa)"
                marcadaInicialmente={produto?.ativo ?? true}
            />
        </>
    );
}
