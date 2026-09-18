import { Form } from '@inertiajs/react';
import EstoqueDaLojaController from '@/actions/App/Http/Controllers/Loja/EstoqueDaLojaController';
import Campo from '@/components/cadastros/campo';
import { Button } from '@/components/ui/button';
import { DialogClose, DialogFooter } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Spinner } from '@/components/ui/spinner';
import type { ProdutoDaLojaData } from '@/types';

/** Quantidade, motivo (na saída) e os botões do movimento de estoque. */
export default function FormularioDoMovimento({
    produto,
    tipo,
    chave,
    rotulo,
    aoSalvar,
}: {
    produto: ProdutoDaLojaData;
    tipo: 'entrada' | 'saida';
    chave: string;
    rotulo: string;
    aoSalvar: () => void;
}) {
    return (
        <Form
            {...EstoqueDaLojaController.store.form(produto.id)}
            options={{ preserveScroll: true }}
            onSuccess={aoSalvar}
            noValidate
            className="grid gap-4"
        >
            {({ processing, errors }) => (
                <>
                    <input
                        type="hidden"
                        name="chave_idempotencia"
                        value={chave}
                    />
                    <input type="hidden" name="tipo" value={tipo} />
                    <Campo
                        id="quantidade"
                        rotulo="Quantidade"
                        erro={errors.quantidade}
                    >
                        <Input
                            id="quantidade"
                            name="quantidade"
                            type="number"
                            inputMode="numeric"
                            min={1}
                            defaultValue={1}
                            className="h-12 text-lg tabular-nums"
                            autoFocus
                        />
                    </Campo>
                    {tipo === 'saida' && (
                        <Campo id="motivo" rotulo="Motivo" erro={errors.motivo}>
                            <Input
                                id="motivo"
                                name="motivo"
                                placeholder="Ex.: perda, uso no salão"
                            />
                        </Campo>
                    )}
                    <DialogFooter>
                        <DialogClose asChild>
                            <Button type="button" variant="outline">
                                Cancelar
                            </Button>
                        </DialogClose>
                        <Button disabled={processing}>
                            {processing && <Spinner />}
                            {rotulo}
                        </Button>
                    </DialogFooter>
                </>
            )}
        </Form>
    );
}
