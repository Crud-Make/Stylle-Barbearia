import { Form } from '@inertiajs/react';
import { Pencil } from 'lucide-react';
import { useState } from 'react';
import PlanoAVendaController from '@/actions/App/Http/Controllers/Planos/PlanoAVendaController';
import InputError from '@/components/input-error';
import ApagarPlano from '@/components/planos/apagar-plano';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { textoDeCentavos } from '@/lib/reais-digitados';
import type { PlanoAVendaData } from '@/types';

export function Campo({
    id,
    rotulo,
    erro,
    ...input
}: React.ComponentProps<typeof Input> & { rotulo: string; erro?: string }) {
    return (
        <div className="grid gap-2">
            <Label htmlFor={id}>{rotulo}</Label>
            <Input id={id} name={id} className="h-11" {...input} />
            <InputError message={erro} />
        </div>
    );
}

/** Editar um plano à venda: preço, atendimentos e prazo, com a lixeira. Cada atendimento vale preço ÷ atendimentos. */
export default function EditarPlano({ plano }: { plano: PlanoAVendaData }) {
    const [aberto, setAberto] = useState(false);

    return (
        <Dialog open={aberto} onOpenChange={setAberto}>
            <DialogTrigger asChild>
                <Button
                    variant="outline"
                    className="h-11 w-full rounded-xl border-[#3A3426] bg-transparent font-bold text-[#F3EEE2] hover:bg-[#1D1A14] hover:text-[#F3EEE2]"
                >
                    <Pencil />
                    Editar plano
                </Button>
            </DialogTrigger>
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Editar {plano.nome}</DialogTitle>
                    <DialogDescription>
                        Vale para as vendas novas; quem já comprou segue com o
                        que pagou.
                    </DialogDescription>
                </DialogHeader>
                <Form
                    {...PlanoAVendaController.update.form(plano.id)}
                    options={{ preserveScroll: true }}
                    onSuccess={() => setAberto(false)}
                    className="grid gap-4"
                >
                    {({ processing, errors }) => (
                        <>
                            <Campo
                                id="preco"
                                rotulo="Preço (R$)"
                                inputMode="decimal"
                                defaultValue={textoDeCentavos(
                                    plano.precoCentavos,
                                )}
                                erro={errors.preco}
                            />
                            <Campo
                                id="atendimentos"
                                rotulo="Atendimentos"
                                type="number"
                                min={1}
                                defaultValue={plano.atendimentos}
                                erro={errors.atendimentos}
                            />
                            <Campo
                                id="validade_dias"
                                rotulo="Prazo (dias)"
                                type="number"
                                min={1}
                                defaultValue={plano.validadeDias}
                                erro={errors.validade_dias}
                            />
                            <DialogFooter className="flex-row items-center justify-between sm:justify-between">
                                <ApagarPlano
                                    plano={plano}
                                    aoApagar={() => setAberto(false)}
                                />
                                <Button
                                    type="submit"
                                    size="lg"
                                    disabled={processing}
                                    className="h-12 w-full text-base sm:w-auto"
                                >
                                    {processing && <Spinner />}
                                    Salvar plano
                                </Button>
                            </DialogFooter>
                        </>
                    )}
                </Form>
            </DialogContent>
        </Dialog>
    );
}
