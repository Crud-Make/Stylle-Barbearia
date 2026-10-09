import { Form } from '@inertiajs/react';
import VindaDoPlanoController from '@/actions/App/Http/Controllers/Planos/VindaDoPlanoController';
import EscolhaEmBotoes from '@/components/caixa/escolha-em-botoes';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { DialogFooter } from '@/components/ui/dialog';
import { Spinner } from '@/components/ui/spinner';
import type { OpcaoDeVinda } from '@/lib/planos';
import type { ClienteDoPlanoData, OpcaoDeBarbeiroData } from '@/types';

/** Quem atendeu e o envio da vinda, com os serviços e o plano em campos escondidos. */
export default function FormularioDaVinda({
    caixaId,
    plano,
    vinda,
    chave,
    barbeiros,
    aoMarcar,
}: {
    caixaId: string;
    plano: ClienteDoPlanoData;
    vinda: OpcaoDeVinda;
    chave: string;
    barbeiros: OpcaoDeBarbeiroData[];
    aoMarcar: () => void;
}) {
    return (
        <Form
            {...VindaDoPlanoController.store.form(caixaId)}
            options={{ preserveScroll: true }}
            onSuccess={aoMarcar}
            className="grid gap-5"
        >
            {({ processing, errors }) => (
                <>
                    <input
                        type="hidden"
                        name="chave_idempotencia"
                        value={chave}
                    />
                    <input
                        type="hidden"
                        name="cliente_id"
                        value={plano.clienteId}
                    />
                    <input
                        type="hidden"
                        name="assinatura_id"
                        value={plano.id}
                    />
                    <input type="hidden" name="valor" value="0" />
                    {vinda.servicoIds.map((id) => (
                        <input
                            key={id}
                            type="hidden"
                            name="servicos[]"
                            value={id}
                        />
                    ))}
                    <EscolhaEmBotoes
                        nome="profissional_id"
                        rotulo="Quem atendeu"
                        opcoes={barbeiros.map((b) => ({
                            valor: b.id,
                            rotulo: b.nome,
                        }))}
                        erro={errors.profissional_id}
                    />
                    <InputError
                        message={errors.servicos ?? errors.assinatura_id}
                    />
                    <DialogFooter>
                        <Button
                            type="submit"
                            size="lg"
                            disabled={processing}
                            className="h-12 w-full text-base sm:w-auto"
                        >
                            {processing && <Spinner />}
                            Marcar vinda
                        </Button>
                    </DialogFooter>
                </>
            )}
        </Form>
    );
}
