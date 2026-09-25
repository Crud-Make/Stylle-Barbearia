import { Form } from '@inertiajs/react';
import { UserPlus } from 'lucide-react';
import { useState } from 'react';
import IndicacaoController from '@/actions/App/Http/Controllers/Indicacoes/IndicacaoController';
import EscolhaDeQuemIndicou from '@/components/indicacoes/escolha-de-quem-indicou';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useClientesAoAbrir } from '@/hooks/use-clientes-ao-abrir';
import { useSchemaValidation } from '@/hooks/use-schema-validation';
import type { IndicacaoForm } from '@/schemas/indicacoes/indicacao';
import { indicacaoSchema } from '@/schemas/indicacoes/indicacao';
import type { ClienteParaMarcarData } from '@/types';

/** O nome de quem foi indicado, como for digitado. */
function CampoDoIndicado({ erro }: { erro?: string }) {
    return (
        <div className="grid gap-2">
            <Label htmlFor="indicado_nome">Quem foi indicado</Label>
            <Input id="indicado_nome" name="indicado_nome" autoComplete="off" />
            <InputError message={erro} />
        </div>
    );
}

/**
 * Botão que abre o registro de uma indicação: quem indicou (busca entre os clientes, carregados
 * na primeira abertura) e o nome de quem veio. A chave de idempotência nasce a cada abertura.
 */
export default function RegistrarIndicacao({
    clientes,
}: {
    clientes: ClienteParaMarcarData[] | undefined;
}) {
    const [aberto, setAberto] = useState(false);
    const [chave, setChave] = useState(() => crypto.randomUUID());
    const validacao = useSchemaValidation(indicacaoSchema);
    useClientesAoAbrir(aberto, clientes !== undefined);

    return (
        <Dialog
            open={aberto}
            onOpenChange={(abrir) => {
                setAberto(abrir);
                if (abrir) {
                    setChave(crypto.randomUUID());
                }
            }}
        >
            <DialogTrigger asChild>
                <Button variant="outline">
                    <UserPlus />
                    Registrar indicação
                </Button>
            </DialogTrigger>
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Registrar indicação</DialogTitle>
                    <DialogDescription>
                        Cada pessoa trazida vale 10 pontos para o cliente.
                    </DialogDescription>
                </DialogHeader>
                {aberto && (
                    <Form<IndicacaoForm>
                        {...IndicacaoController.store.form()}
                        {...validacao}
                        noValidate
                        options={{ preserveScroll: true }}
                        onSuccess={() => setAberto(false)}
                        className="flex flex-col gap-4"
                    >
                        {({ processing, errors }) => (
                            <>
                                <input
                                    type="hidden"
                                    name="chave_idempotencia"
                                    value={chave}
                                />
                                <EscolhaDeQuemIndicou
                                    clientes={clientes}
                                    erro={errors.cliente_id}
                                />
                                <CampoDoIndicado erro={errors.indicado_nome} />
                                <DialogFooter>
                                    <DialogClose asChild>
                                        <Button type="button" variant="outline">
                                            Cancelar
                                        </Button>
                                    </DialogClose>
                                    <Button disabled={processing}>
                                        Registrar
                                    </Button>
                                </DialogFooter>
                            </>
                        )}
                    </Form>
                )}
            </DialogContent>
        </Dialog>
    );
}
