import { Form } from '@inertiajs/react';
import { Plus } from 'lucide-react';
import { useState } from 'react';
import FiadoController from '@/actions/App/Http/Controllers/Fiado/FiadoController';
import CamposDoFiado from '@/components/fiado/campos-do-fiado';
import EscolhaDeQuemIndicou from '@/components/indicacoes/escolha-de-quem-indicou';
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
import { useClientesAoAbrir } from '@/hooks/use-clientes-ao-abrir';
import { useSchemaValidation } from '@/hooks/use-schema-validation';
import { novaChave } from '@/lib/reais-digitados';
import type { LancarFiadoForm } from '@/schemas/fiado/fiado';
import { lancarFiadoSchema } from '@/schemas/fiado/fiado';
import type { ClienteParaMarcarData } from '@/types';

/**
 * Botão que lança um inadimplente à mão, fora do caixa: o cliente (busca entre os cadastrados,
 * carregados na primeira abertura), quanto deve, desde quando e o porquê.
 */
export default function LancarFiado({
    clientes,
    hoje,
}: {
    clientes: ClienteParaMarcarData[] | undefined;
    hoje: string;
}) {
    const [aberto, setAberto] = useState(false);
    const [chave, setChave] = useState(novaChave);
    const validacao = useSchemaValidation(lancarFiadoSchema);
    useClientesAoAbrir(aberto, clientes !== undefined);

    return (
        <Dialog
            open={aberto}
            onOpenChange={(abrir) => {
                setAberto(abrir);
                if (abrir) {
                    setChave(novaChave());
                }
            }}
        >
            <DialogTrigger asChild>
                <Button>
                    <Plus />
                    Lançar inadimplente
                </Button>
            </DialogTrigger>
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Lançar inadimplente</DialogTitle>
                    <DialogDescription>
                        Para quem ficou devendo fora do caixa. O que fica
                        devendo no atendimento já entra sozinho.
                    </DialogDescription>
                </DialogHeader>
                {aberto && (
                    <Form<LancarFiadoForm>
                        {...FiadoController.store.form()}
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
                                    rotulo="Cliente"
                                    clientes={clientes}
                                    erro={errors.cliente_id}
                                />
                                <CamposDoFiado erros={errors} hoje={hoje} />
                                <DialogFooter>
                                    <DialogClose asChild>
                                        <Button type="button" variant="outline">
                                            Cancelar
                                        </Button>
                                    </DialogClose>
                                    <Button disabled={processing}>
                                        Lançar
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
