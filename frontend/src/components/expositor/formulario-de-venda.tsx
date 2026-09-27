import { Form } from '@inertiajs/react';
import { useState } from 'react';
import VendaDoExpositorController from '@/actions/App/Http/Controllers/Expositor/VendaDoExpositorController';
import EscolhaEmBotoes from '@/components/caixa/escolha-em-botoes';
import EscolhaDeBebida from '@/components/expositor/escolha-de-bebida';
import SeletorDeQuantidade from '@/components/expositor/seletor-de-quantidade';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { DialogFooter } from '@/components/ui/dialog';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import {
    formasQueEntramNoCaixa,
    formatarCentavos,
    nomesDeFormaPagamento,
} from '@/lib/formato';
import type { BebidaDoExpositorData } from '@/types';

const formas = formasQueEntramNoCaixa.map((valor) => ({
    valor,
    rotulo: nomesDeFormaPagamento[valor],
}));

/** Venda de bebida: qual, quantas (até o estoque) e como pagou; o botão mostra o total. */
export default function FormularioDeVenda({
    caixaId,
    chave,
    bebidas,
    aoVender,
}: {
    caixaId: string;
    chave: string;
    bebidas: BebidaDoExpositorData[];
    aoVender: () => void;
}) {
    const [bebidaId, setBebidaId] = useState('');
    const [quantidade, setQuantidade] = useState(1);
    const bebida = bebidas.find((b) => b.id === bebidaId);
    const maximo = Math.max(1, bebida?.estoque ?? 1);

    function escolher(id: string) {
        const nova = bebidas.find((b) => b.id === id);
        setBebidaId(id);
        setQuantidade((atual) =>
            Math.min(atual, Math.max(1, nova?.estoque ?? 1)),
        );
    }

    return (
        <Form
            {...VendaDoExpositorController.store.form(caixaId)}
            options={{ preserveScroll: true }}
            onSuccess={aoVender}
            noValidate
            className="grid gap-5"
        >
            {({ processing, errors }) => (
                <>
                    <input
                        type="hidden"
                        name="chave_idempotencia"
                        value={chave}
                    />
                    <input type="hidden" name="quantidade" value={quantidade} />
                    <EscolhaDeBebida
                        bebidas={bebidas}
                        escolhida={bebidaId}
                        aoEscolher={escolher}
                        erro={errors.produto_id}
                    />
                    <div className="grid gap-2">
                        <Label>Quantidade</Label>
                        <SeletorDeQuantidade
                            valor={quantidade}
                            maximo={maximo}
                            aoMudar={setQuantidade}
                            rotulo="quantidade"
                        />
                        <InputError message={errors.quantidade} />
                    </div>
                    <EscolhaEmBotoes
                        nome="forma_pagamento"
                        rotulo="Forma de pagamento"
                        opcoes={formas}
                        erro={errors.forma_pagamento}
                    />
                    <DialogFooter>
                        <Button
                            type="submit"
                            size="lg"
                            disabled={processing}
                            className="h-12 w-full text-base sm:w-auto"
                        >
                            {processing && <Spinner />}
                            Vender
                            {bebida !== undefined &&
                                ` ${formatarCentavos(bebida.precoCentavos * quantidade)}`}
                        </Button>
                    </DialogFooter>
                </>
            )}
        </Form>
    );
}
