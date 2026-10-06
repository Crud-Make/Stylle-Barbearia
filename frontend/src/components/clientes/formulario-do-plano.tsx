import { Form } from '@inertiajs/react';
import AssinaturaController from '@/actions/App/Http/Controllers/Planos/AssinaturaController';
import EscolhaDeCliente from '@/components/caixa/escolha-de-cliente';
import EscolhaEmBotoes from '@/components/caixa/escolha-em-botoes';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { DialogFooter } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import type { AssinaturaAtivaData, OpcoesDoPlanoData } from '@/types';

/** Campos do "Alterar": cliente, quem vendeu e observação. */
export default function FormularioDoPlano({
    plano,
    opcoes,
    aoSalvar,
}: {
    plano: AssinaturaAtivaData;
    opcoes: OpcoesDoPlanoData;
    aoSalvar: () => void;
}) {
    const cliente =
        opcoes.clientes.find((c) => c.id === plano.clienteId) ?? null;

    return (
        <Form
            {...AssinaturaController.update.form(plano.id)}
            options={{ preserveScroll: true }}
            onSuccess={aoSalvar}
            noValidate
            className="grid gap-5"
        >
            {({ processing, errors }) => (
                <>
                    <EscolhaDeCliente
                        rotulo="Cliente"
                        clientes={opcoes.clientes}
                        inicial={cliente}
                        erro={errors.cliente_id}
                    />
                    <EscolhaEmBotoes
                        nome="vendedor_id"
                        rotulo="Quem vendeu"
                        opcoes={opcoes.vendedores.map((v) => ({
                            valor: v.id,
                            rotulo: v.nome,
                        }))}
                        valorInicial={plano.vendedorId ?? undefined}
                        erro={errors.vendedor_id}
                    />
                    <div className="grid gap-2">
                        <Label htmlFor="observacao_do_plano">Observação</Label>
                        <Input
                            id="observacao_do_plano"
                            name="observacao"
                            defaultValue={plano.observacao ?? ''}
                            maxLength={500}
                        />
                        <InputError message={errors.observacao} />
                    </div>
                    <DialogFooter>
                        <Button
                            type="submit"
                            size="lg"
                            disabled={processing}
                            className="h-12 w-full text-base sm:w-auto"
                        >
                            {processing && <Spinner />}
                            Salvar
                        </Button>
                    </DialogFooter>
                </>
            )}
        </Form>
    );
}
