import { Form } from '@inertiajs/react';
import { Plus } from 'lucide-react';
import { useState } from 'react';
import PlanoAVendaController from '@/actions/App/Http/Controllers/Planos/PlanoAVendaController';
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
import { Spinner } from '@/components/ui/spinner';
import { Campo } from '@/components/planos/editar-plano';

/** Plano novo (só o dono): nome, preço, atendimentos e prazo. Entra à venda valendo cabelo e barba. */
export default function CriarPlano() {
    const [aberto, setAberto] = useState(false);

    return (
        <Dialog open={aberto} onOpenChange={setAberto}>
            <DialogTrigger asChild>
                <Button className="h-11 rounded-xl font-bold">
                    <Plus />
                    Novo plano
                </Button>
            </DialogTrigger>
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Novo plano</DialogTitle>
                    <DialogDescription>
                        Cada vinda gasta 1 atendimento: cabelo, barba ou os
                        dois.
                    </DialogDescription>
                </DialogHeader>
                <Form
                    {...PlanoAVendaController.store.form()}
                    options={{ preserveScroll: true }}
                    resetOnSuccess
                    onSuccess={() => setAberto(false)}
                    className="grid gap-4"
                >
                    {({ processing, errors }) => (
                        <>
                            <Campo
                                id="nome"
                                rotulo="Nome"
                                placeholder="Plano Gold"
                                maxLength={60}
                                erro={errors.nome}
                            />
                            <Campo
                                id="preco"
                                rotulo="Preço (R$)"
                                inputMode="decimal"
                                placeholder="150,00"
                                erro={errors.preco}
                            />
                            <Campo
                                id="atendimentos"
                                rotulo="Atendimentos"
                                type="number"
                                min={1}
                                defaultValue={4}
                                erro={errors.atendimentos}
                            />
                            <Campo
                                id="validade_dias"
                                rotulo="Prazo (dias)"
                                type="number"
                                min={1}
                                defaultValue={30}
                                erro={errors.validade_dias}
                            />
                            <DialogFooter>
                                <Button
                                    type="submit"
                                    size="lg"
                                    disabled={processing}
                                    className="h-12 w-full text-base sm:w-auto"
                                >
                                    {processing && <Spinner />}
                                    Criar plano
                                </Button>
                            </DialogFooter>
                        </>
                    )}
                </Form>
            </DialogContent>
        </Dialog>
    );
}
