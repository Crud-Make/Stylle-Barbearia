import { Form } from '@inertiajs/react';
import { CalendarClock } from 'lucide-react';
import { useState } from 'react';
import PrazoDoPlanoController from '@/actions/App/Http/Controllers/Planos/PrazoDoPlanoController';
import InputError from '@/components/input-error';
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
import type { ClienteDoPlanoData } from '@/types';

/** Editar prazo: até quando o plano vale; o reloginho passa a contar até a data nova. */
export default function EditarPrazo({ plano }: { plano: ClienteDoPlanoData }) {
    const [aberto, setAberto] = useState(false);

    return (
        <Dialog open={aberto} onOpenChange={setAberto}>
            <DialogTrigger asChild>
                <Button
                    variant="ghost"
                    size="icon"
                    className="size-8"
                    aria-label={`Editar o prazo do plano de ${plano.cliente}`}
                >
                    <CalendarClock className="size-4" />
                </Button>
            </DialogTrigger>
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Prazo do plano de {plano.cliente}</DialogTitle>
                    <DialogDescription>
                        {plano.plano}. Escolha até quando ele vale.
                    </DialogDescription>
                </DialogHeader>
                <Form
                    {...PrazoDoPlanoController.update.form(plano.id)}
                    options={{ preserveScroll: true }}
                    onSuccess={() => setAberto(false)}
                    className="grid gap-4"
                >
                    {({ processing, errors }) => (
                        <>
                            <div className="grid gap-2">
                                <Label htmlFor="fim">Vale até</Label>
                                <Input
                                    id="fim"
                                    name="fim"
                                    type="date"
                                    min={plano.inicio}
                                    defaultValue={plano.validoAte ?? ''}
                                    className="h-11"
                                />
                                <InputError message={errors.fim} />
                            </div>
                            <DialogFooter>
                                <Button
                                    type="submit"
                                    size="lg"
                                    disabled={processing}
                                    className="h-12 w-full text-base sm:w-auto"
                                >
                                    {processing && <Spinner />}
                                    Salvar prazo
                                </Button>
                            </DialogFooter>
                        </>
                    )}
                </Form>
            </DialogContent>
        </Dialog>
    );
}
