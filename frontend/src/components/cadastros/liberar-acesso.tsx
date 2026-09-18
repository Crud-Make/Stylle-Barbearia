import { Form } from '@inertiajs/react';
import { useState } from 'react';
import PedidoDeAcessoController from '@/actions/App/Http/Controllers/Cadastros/PedidoDeAcessoController';
import ProfissionalController from '@/actions/App/Http/Controllers/Cadastros/ProfissionalController';
import TextLink from '@/components/text-link';
import CampoDeSelecao from '@/components/cadastros/campo-de-selecao';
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
import { emojiDoPapel } from '@/lib/emojis';
import { nomesDePapel } from '@/lib/formato';
import type { PedidoDeAcessoData, ProfissionalSemContaData } from '@/types';

/** "Liberar": o dono diz quem a conta é na equipe; o papel vem do profissional escolhido. */
export default function LiberarAcesso({
    pedido,
    semConta,
}: {
    pedido: PedidoDeAcessoData;
    semConta: ProfissionalSemContaData[];
}) {
    const [aberto, setAberto] = useState(false);
    const nomes = Object.fromEntries(
        semConta.map((p) => [
            p.id,
            `${emojiDoPapel[p.papel]} ${p.nome} · ${nomesDePapel[p.papel]}`,
        ]),
    );
    const inicial = pedido.sugestao_id ?? semConta[0]?.id;

    return (
        <Dialog open={aberto} onOpenChange={setAberto}>
            <DialogTrigger asChild>
                <Button size="sm">Liberar</Button>
            </DialogTrigger>
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Liberar {pedido.nome}</DialogTitle>
                    <DialogDescription>{pedido.email}</DialogDescription>
                </DialogHeader>
                <Form
                    {...PedidoDeAcessoController.store.form(pedido.id)}
                    options={{ preserveScroll: true }}
                    onSuccess={() => setAberto(false)}
                    className="grid gap-4"
                >
                    {({ processing, errors }) => (
                        <>
                            {inicial === undefined ? (
                                <p className="text-muted-foreground text-sm">
                                    Todos da equipe já têm conta.
                                </p>
                            ) : (
                                <CampoDeSelecao
                                    id="profissional_id"
                                    rotulo="Essa conta é de"
                                    dica="Ela vai ver o que esse profissional vê, pelo papel dele na equipe."
                                    erro={
                                        errors.profissional_id ?? errors.acesso
                                    }
                                    opcoes={semConta.map((p) => p.id)}
                                    nomes={nomes}
                                    valorInicial={inicial}
                                />
                            )}
                            <TextLink
                                href={ProfissionalController.create()}
                                className="text-sm"
                            >
                                Não está na lista? Cadastrar novo profissional
                            </TextLink>
                            <DialogFooter>
                                <DialogClose asChild>
                                    <Button type="button" variant="outline">
                                        Cancelar
                                    </Button>
                                </DialogClose>
                                <Button
                                    disabled={
                                        processing || inicial === undefined
                                    }
                                >
                                    {processing && <Spinner />}
                                    Liberar acesso
                                </Button>
                            </DialogFooter>
                        </>
                    )}
                </Form>
            </DialogContent>
        </Dialog>
    );
}
