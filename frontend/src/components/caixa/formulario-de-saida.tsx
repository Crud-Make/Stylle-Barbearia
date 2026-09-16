import { Form } from '@inertiajs/react';
import { useState } from 'react';
import SaidaController from '@/actions/App/Http/Controllers/Caixa/SaidaController';
import CamposDaSaida from '@/components/caixa/campos-da-saida';
import { Button } from '@/components/ui/button';
import { DialogClose, DialogFooter } from '@/components/ui/dialog';
import type { ProfissionalDoValeData } from '@/types';

/**
 * Formulário da saída. A chave de idempotência nasce quando o formulário monta: o duplo clique
 * manda a mesma chave e o servidor não duplica a saída.
 */
export default function FormularioDeSaida({
    caixaId,
    profissionais,
    aoRegistrar,
}: {
    caixaId: string;
    profissionais: ProfissionalDoValeData[];
    aoRegistrar: () => void;
}) {
    const [chave] = useState(() => crypto.randomUUID());

    return (
        <Form
            {...SaidaController.store.form(caixaId)}
            noValidate
            onSuccess={aoRegistrar}
            className="flex flex-col gap-4"
        >
            {({ processing, errors }) => (
                <>
                    <input
                        type="hidden"
                        name="chave_idempotencia"
                        value={chave}
                    />
                    <CamposDaSaida
                        profissionais={profissionais}
                        erros={errors}
                    />
                    <DialogFooter>
                        <DialogClose asChild>
                            <Button type="button" variant="outline">
                                Cancelar
                            </Button>
                        </DialogClose>
                        <Button disabled={processing}>Registrar saída</Button>
                    </DialogFooter>
                </>
            )}
        </Form>
    );
}
