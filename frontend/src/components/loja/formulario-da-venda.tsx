import { Form } from '@inertiajs/react';
import { useState } from 'react';
import VendaDaLojaController from '@/actions/App/Http/Controllers/Loja/VendaDaLojaController';
import { formasDePagamento } from '@/components/caixa/campos-do-atendimento';
import EscolhaDeCliente from '@/components/caixa/escolha-de-cliente';
import EscolhaEmBotoes from '@/components/caixa/escolha-em-botoes';
import Carrinho from '@/components/loja/carrinho';
import ProdutosParaVender from '@/components/loja/produtos-para-vender';
import { Button } from '@/components/ui/button';
import { DialogFooter } from '@/components/ui/dialog';
import { Spinner } from '@/components/ui/spinner';
import type { ItemNoCarrinho } from '@/lib/carrinho';
import { adicionar, totais } from '@/lib/carrinho';
import { formatarCentavos } from '@/lib/formato';
import type { OpcaoDeClienteData, OpcoesDaLojaData } from '@/types';

/** Venda da loja: produtos no carrinho, quem vendeu, como pagou e o cliente (opcional). */
export default function FormularioDaVenda({
    caixaId,
    chave,
    loja,
    clientes,
    aoVender,
}: {
    caixaId: string;
    chave: string;
    loja: OpcoesDaLojaData;
    clientes: OpcaoDeClienteData[];
    aoVender: () => void;
}) {
    const [itens, setItens] = useState<ItemNoCarrinho[]>([]);
    const soma = totais(itens);

    return (
        <Form
            {...VendaDaLojaController.store.form(caixaId)}
            options={{ preserveScroll: true }}
            onSuccess={aoVender}
            noValidate
            className="grid gap-5"
        >
            {({ processing, errors }) => (
                <>
                    <input type="hidden" name="carrinho_id" value={chave} />
                    <ProdutosParaVender
                        produtos={loja.produtos}
                        aoAdicionar={(p) => setItens(adicionar(itens, p))}
                    />
                    <Carrinho itens={itens} aoMudar={setItens} erros={errors} />
                    <EscolhaEmBotoes
                        nome="vendedor_id"
                        rotulo="Quem vendeu"
                        opcoes={loja.vendedores.map((v) => ({
                            valor: v.id,
                            rotulo: v.nome,
                        }))}
                        erro={errors.vendedor_id}
                    />
                    <EscolhaEmBotoes
                        nome="forma_pagamento"
                        rotulo="Forma de pagamento"
                        opcoes={formasDePagamento}
                        erro={errors.forma_pagamento}
                    />
                    <EscolhaDeCliente
                        clientes={clientes}
                        erro={
                            errors.cliente_id ??
                            errors.cliente_novo ??
                            errors.cliente_novo_telefone
                        }
                    />
                    <DialogFooter className="items-center gap-3 sm:justify-between">
                        <span className="text-muted-foreground text-sm tabular-nums">
                            {soma.unidades}{' '}
                            {soma.unidades === 1 ? 'item' : 'itens'} · comissão{' '}
                            {formatarCentavos(soma.comissao)}
                        </span>
                        <Button
                            type="submit"
                            size="lg"
                            disabled={processing || itens.length === 0}
                            className="h-12 w-full text-base sm:w-auto"
                        >
                            {processing && <Spinner />}
                            Vender {formatarCentavos(soma.valor)}
                        </Button>
                    </DialogFooter>
                </>
            )}
        </Form>
    );
}
