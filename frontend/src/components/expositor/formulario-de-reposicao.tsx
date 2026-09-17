import { router } from '@inertiajs/react';
import { useState } from 'react';
import ReposicaoController from '@/actions/App/Http/Controllers/Expositor/ReposicaoController';
import SeletorDeQuantidade from '@/components/expositor/seletor-de-quantidade';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { DialogFooter } from '@/components/ui/dialog';
import { Spinner } from '@/components/ui/spinner';
import { emojiDaBebida } from '@/lib/emojis';
import type { BebidaDoExpositorData } from '@/types';

/** Quantas unidades entraram de cada bebida; só as maiores que zero vão para o servidor. */
export default function FormularioDeReposicao({
    chave,
    bebidas,
    aoRepor,
}: {
    chave: string;
    bebidas: BebidaDoExpositorData[];
    aoRepor: () => void;
}) {
    const [quantidades, setQuantidades] = useState<Record<string, number>>({});
    const [erro, setErro] = useState<string | undefined>();
    const [processando, setProcessando] = useState(false);
    const total = Object.values(quantidades).reduce((soma, q) => soma + q, 0);

    function enviar() {
        const itens = Object.entries(quantidades)
            .filter(([, quantidade]) => quantidade > 0)
            .map(([produto_id, quantidade]) => ({ produto_id, quantidade }));

        router.post(
            ReposicaoController.store.url(),
            { chave_idempotencia: chave, itens },
            {
                preserveScroll: true,
                onStart: () => setProcessando(true),
                onFinish: () => setProcessando(false),
                onError: (erros) => setErro(Object.values(erros)[0]),
                onSuccess: aoRepor,
            },
        );
    }

    return (
        <div className="grid gap-4">
            <ul className="divide-y rounded-xl border">
                {bebidas.map((bebida) => (
                    <li
                        key={bebida.id}
                        className="flex items-center justify-between gap-3 px-4 py-2"
                    >
                        <div className="flex min-w-0 flex-col">
                            <span className="truncate font-medium">
                                {emojiDaBebida(bebida.nome)} {bebida.nome}
                            </span>
                            <span className="text-muted-foreground text-xs tabular-nums">
                                Tem {bebida.estoque} · mínimo{' '}
                                {bebida.estoqueMinimo}
                            </span>
                        </div>
                        <SeletorDeQuantidade
                            valor={quantidades[bebida.id] ?? 0}
                            minimo={0}
                            maximo={999}
                            aoMudar={(q) =>
                                setQuantidades((atual) => ({
                                    ...atual,
                                    [bebida.id]: q,
                                }))
                            }
                            rotulo={`unidades de ${bebida.nome}`}
                        />
                    </li>
                ))}
            </ul>
            <InputError message={erro} />
            <DialogFooter>
                <Button
                    type="button"
                    size="lg"
                    disabled={processando || total === 0}
                    onClick={enviar}
                    className="h-12 w-full text-base sm:w-auto"
                >
                    {processando && <Spinner />}
                    {total === 0
                        ? 'Repor'
                        : `Repor ${total} ${total === 1 ? 'unidade' : 'unidades'}`}
                </Button>
            </DialogFooter>
        </div>
    );
}
