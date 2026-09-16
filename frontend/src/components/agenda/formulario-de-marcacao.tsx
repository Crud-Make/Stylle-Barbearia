import { Form } from '@inertiajs/react';
import { useState } from 'react';
import AgendaController from '@/actions/App/Http/Controllers/Agenda/AgendaController';
import CampoDeObservacao from '@/components/agenda/campo-de-observacao';
import EscolhaDeCliente from '@/components/agenda/escolha-de-cliente';
import EscolhaDeServicos from '@/components/agenda/escolha-de-servicos';
import Campo from '@/components/cadastros/campo';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { DialogClose, DialogFooter } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import type {
    BarbeiroNaAgendaData,
    ClienteParaMarcarData,
    ServicoParaMarcarData,
} from '@/types';

/** Campos para marcar um horário. A chave de idempotência nasce quando o formulário abre. */
export default function FormularioDeMarcacao({
    data,
    barbeiro,
    hora,
    servicos,
    clientes,
    aoMarcar,
}: {
    data: string;
    barbeiro: BarbeiroNaAgendaData;
    hora: string;
    servicos: ServicoParaMarcarData[];
    clientes: ClienteParaMarcarData[] | undefined;
    aoMarcar: () => void;
}) {
    const [chave] = useState(() => crypto.randomUUID());

    return (
        <Form
            {...AgendaController.store.form()}
            options={{ preserveScroll: true, preserveState: true }}
            onSuccess={aoMarcar}
            className="flex flex-col gap-5"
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
                        name="profissional_id"
                        value={barbeiro.id}
                    />
                    <input type="hidden" name="data" value={data} />

                    <Campo id="hora" rotulo="Horário" erro={errors.hora}>
                        <Input
                            id="hora"
                            name="hora"
                            type="time"
                            step={300}
                            defaultValue={hora}
                            className="w-32"
                        />
                    </Campo>
                    <EscolhaDeCliente
                        clientes={clientes}
                        erro={errors.cliente_id}
                    />
                    <EscolhaDeServicos
                        servicos={servicos}
                        erro={errors.servicos ?? errors['servicos.0']}
                    />
                    <CampoDeObservacao erro={errors.observacao} />
                    <InputError
                        message={
                            errors.profissional_id ??
                            errors.data ??
                            errors.chave_idempotencia
                        }
                    />

                    <DialogFooter>
                        <DialogClose asChild>
                            <Button type="button" variant="outline">
                                Voltar
                            </Button>
                        </DialogClose>
                        <Button disabled={processing}>Marcar horário</Button>
                    </DialogFooter>
                </>
            )}
        </Form>
    );
}
