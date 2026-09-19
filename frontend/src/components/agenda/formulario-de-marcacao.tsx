import { Form } from '@inertiajs/react';
import { useState } from 'react';
import AgendaController from '@/actions/App/Http/Controllers/Agenda/AgendaController';
import BarbeiroEHorario from '@/components/agenda/barbeiro-e-horario';
import EscolhaDeCliente from '@/components/agenda/escolha-de-cliente';
import CorteEServicos from '@/components/agenda/corte-e-servicos';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { DialogClose, DialogFooter } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import type { AgendaDoDiaData, ClienteParaMarcarData } from '@/types';

/** Campos para marcar um horário. A chave de idempotência nasce quando o formulário abre; escolher um corte do cardápio já marca o serviço dele. */
export default function FormularioDeMarcacao({
    agenda,
    barbeiroInicial,
    horaInicial,
    clientes,
    aoMarcar,
}: {
    agenda: AgendaDoDiaData;
    barbeiroInicial: string;
    horaInicial: string | undefined;
    clientes: ClienteParaMarcarData[] | undefined;
    aoMarcar: () => void;
}) {
    const [chave] = useState(() => crypto.randomUUID());

    return (
        <Form
            {...AgendaController.store.form()}
            options={{ preserveScroll: true }}
            onSuccess={aoMarcar}
            className="flex flex-col gap-4"
        >
            {({ processing, errors }) => (
                <>
                    <input
                        type="hidden"
                        name="chave_idempotencia"
                        value={chave}
                    />
                    <input type="hidden" name="data" value={agenda.data} />

                    <BarbeiroEHorario
                        barbeiros={agenda.barbeiros.filter(
                            (b) => b.inicio !== null,
                        )}
                        horarios={agenda.horarios}
                        barbeiroInicial={barbeiroInicial}
                        horaInicial={horaInicial}
                        erro={errors.hora ?? errors.profissional_id}
                    />
                    <EscolhaDeCliente
                        clientes={clientes}
                        erro={errors.cliente_id}
                        errosDoNovo={{
                            nome: errors['cliente_novo.nome'],
                            aniversario: errors['cliente_novo.aniversario'],
                            telefone: errors['cliente_novo.telefone'],
                            cidade: errors['cliente_novo.cidade'],
                        }}
                    />
                    <CorteEServicos agenda={agenda} erros={errors} />
                    <Input
                        name="observacao"
                        maxLength={500}
                        placeholder="Observação (opcional)"
                        aria-label="Observação"
                    />
                    <InputError
                        message={
                            errors.observacao ??
                            errors.data ??
                            errors.chave_idempotencia
                        }
                    />

                    <DialogFooter>
                        <DialogClose asChild>
                            <Button type="button" variant="ghost">
                                Voltar
                            </Button>
                        </DialogClose>
                        <Button disabled={processing}>Marcar</Button>
                    </DialogFooter>
                </>
            )}
        </Form>
    );
}
