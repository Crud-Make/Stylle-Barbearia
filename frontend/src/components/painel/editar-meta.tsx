import { Form } from '@inertiajs/react';
import { Pencil } from 'lucide-react';
import { useState } from 'react';
import MetaController from '@/actions/App/Http/Controllers/Painel/MetaController';
import EscolhaEmBotoes from '@/components/caixa/escolha-em-botoes';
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
import { Spinner } from '@/components/ui/spinner';
import { useSchemaValidation } from '@/hooks/use-schema-validation';
import { metaSchema } from '@/schemas/painel/meta';
import type { ProgressoDaMetaData } from '@/types';

const periodos = [
    { valor: 'semanal', rotulo: 'Na semana' },
    { valor: 'mensal', rotulo: 'No mês' },
];

/**
 * Lápis da meta: quantos cortes e em que período. Sem profissional, é a meta da barbearia inteira.
 * Só aparece para o dono (podeEditarMeta, da MetaPolicy).
 */
export default function EditarMeta({
    de,
    profissionalId = null,
    progresso,
}: {
    de: string;
    profissionalId?: string | null;
    progresso: ProgressoDaMetaData | null;
}) {
    const [aberto, setAberto] = useState(false);
    const validacao = useSchemaValidation(metaSchema);

    return (
        <Dialog open={aberto} onOpenChange={setAberto}>
            <DialogTrigger asChild>
                <Button
                    variant="ghost"
                    size="icon"
                    className="size-8"
                    aria-label={`Editar a meta de ${de}`}
                >
                    <Pencil className="size-4" />
                </Button>
            </DialogTrigger>
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Meta de {de}</DialogTitle>
                    <DialogDescription>
                        Quantos cortes são a meta e em que período. O painel
                        recalcula na hora.
                    </DialogDescription>
                </DialogHeader>
                <Form
                    {...MetaController.update.form(profissionalId ?? undefined)}
                    {...validacao}
                    options={{ preserveScroll: true }}
                    onSuccess={() => setAberto(false)}
                    noValidate
                    className="grid gap-5"
                >
                    {({ processing, errors }) => (
                        <>
                            <div className="grid gap-2">
                                <Label htmlFor="atendimentos">Cortes</Label>
                                <Input
                                    id="atendimentos"
                                    name="atendimentos"
                                    type="number"
                                    inputMode="numeric"
                                    min={1}
                                    max={999}
                                    defaultValue={progresso?.meta ?? ''}
                                    autoFocus
                                />
                                <InputError message={errors.atendimentos} />
                            </div>
                            <EscolhaEmBotoes
                                nome="periodo"
                                rotulo="Período"
                                opcoes={periodos}
                                valorInicial={progresso?.periodo ?? 'semanal'}
                                erro={errors.periodo}
                            />
                            <DialogFooter>
                                <DialogClose asChild>
                                    <Button type="button" variant="outline">
                                        Cancelar
                                    </Button>
                                </DialogClose>
                                <Button type="submit" disabled={processing}>
                                    {processing && <Spinner />}
                                    Salvar meta
                                </Button>
                            </DialogFooter>
                        </>
                    )}
                </Form>
            </DialogContent>
        </Dialog>
    );
}
