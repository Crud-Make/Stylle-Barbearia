import { Form } from '@inertiajs/react';
import { Trash2 } from 'lucide-react';
import { useState } from 'react';
import IndicacaoController from '@/actions/App/Http/Controllers/Indicacoes/IndicacaoController';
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
import { Spinner } from '@/components/ui/spinner';
import type { IndicacaoDoMesData } from '@/types';

/** Lixeira da indicação (só o dono vê): apaga a registrada por engano e tira os 10 pontos. */
export default function ApagarIndicacao({
    indicacao,
}: {
    indicacao: IndicacaoDoMesData;
}) {
    const [aberto, setAberto] = useState(false);

    return (
        <Dialog open={aberto} onOpenChange={setAberto}>
            <DialogTrigger asChild>
                <Button
                    variant="ghost"
                    size="icon"
                    className="size-8 text-red-600 hover:text-red-700 dark:text-red-400"
                    aria-label={`Apagar indicação de ${indicacao.indicadoNome} por ${indicacao.clienteNome}`}
                >
                    <Trash2 className="size-4" />
                </Button>
            </DialogTrigger>
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Apagar indicação?</DialogTitle>
                    <DialogDescription>
                        {indicacao.clienteNome} indicou {indicacao.indicadoNome}
                        . Os 10 pontos saem do ranking.
                    </DialogDescription>
                </DialogHeader>
                <Form
                    {...IndicacaoController.destroy.form(indicacao.id)}
                    options={{ preserveScroll: true }}
                    onSuccess={() => setAberto(false)}
                >
                    {({ processing }) => (
                        <DialogFooter>
                            <DialogClose asChild>
                                <Button type="button" variant="outline">
                                    Cancelar
                                </Button>
                            </DialogClose>
                            <Button variant="destructive" disabled={processing}>
                                {processing && <Spinner />}
                                Apagar indicação
                            </Button>
                        </DialogFooter>
                    )}
                </Form>
            </DialogContent>
        </Dialog>
    );
}
