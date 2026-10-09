import { Form } from '@inertiajs/react';
import { useState } from 'react';
import VendaDeComboController from '@/actions/App/Http/Controllers/Combos/VendaDeComboController';
import PlanoController from '@/actions/App/Http/Controllers/Planos/PlanoController';
import { formasDePagamento } from '@/components/caixa/campos-do-atendimento';
import EscolhaDeCliente from '@/components/caixa/escolha-de-cliente';
import EscolhaEmBotoes from '@/components/caixa/escolha-em-botoes';
import CombosParaVender from '@/components/combos/combos-para-vender';
import { Button } from '@/components/ui/button';
import { DialogFooter } from '@/components/ui/dialog';
import { Spinner } from '@/components/ui/spinner';
import { formatarCentavos } from '@/lib/formato';
import type {
    ComboData,
    OpcaoDeClienteData,
    VendedorDaLojaData,
} from '@/types';

/** Botão de confirmar a venda, com o preço do combo escolhido. */
function BotaoDeVender({
    rotulo,
    processando,
    combo,
}: {
    rotulo: string;
    processando: boolean;
    combo: ComboData | null;
}) {
    return (
        <DialogFooter>
            <Button
                type="submit"
                size="lg"
                disabled={processando || combo === null}
                className="h-12 w-full text-base sm:w-auto"
            >
                {processando && <Spinner />}
                {rotulo}
                {combo !== null && ` ${formatarCentavos(combo.precoCentavos)}`}
            </Button>
        </DialogFooter>
    );
}

/**
 * Venda do combo: qual combo, para qual cliente, quem vendeu e como pagou. Na aba Planos, a mesma
 * venda volta para a aba em vez do caixa.
 */
export default function FormularioDoCombo({
    caixaId,
    chave,
    combos,
    clientes,
    vendedores,
    aoVender,
    naAbaPlanos = false,
}: {
    caixaId: string;
    chave: string;
    combos: ComboData[];
    clientes: OpcaoDeClienteData[];
    vendedores: VendedorDaLojaData[];
    aoVender: () => void;
    naAbaPlanos?: boolean;
}) {
    const [combo, setCombo] = useState<ComboData | null>(null);

    return (
        <Form
            {...(naAbaPlanos
                ? PlanoController.store.form(caixaId)
                : VendaDeComboController.store.form(caixaId))}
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
                    <CombosParaVender
                        combos={combos}
                        aoEscolher={setCombo}
                        erro={errors.plano_id}
                    />
                    <EscolhaDeCliente
                        rotulo="Cliente"
                        clientes={clientes}
                        erro={
                            errors.cliente_id ??
                            errors.cliente_novo ??
                            errors.cliente_novo_telefone
                        }
                    />
                    <EscolhaEmBotoes
                        nome="vendedor_id"
                        rotulo="Quem vendeu"
                        opcoes={vendedores.map((v) => ({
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
                    <BotaoDeVender
                        rotulo={
                            naAbaPlanos ? 'Registrar no plano' : 'Vender combo'
                        }
                        processando={processing}
                        combo={combo}
                    />
                </>
            )}
        </Form>
    );
}
