import { Form } from '@inertiajs/react';
import { Trash2 } from 'lucide-react';
import { useState } from 'react';
import AtendimentoController from '@/actions/App/Http/Controllers/Caixa/AtendimentoController';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import type { AtendimentoDoCaixaData } from '@/types';

/**
 * Lixeira do lançamento, dentro da canetinha: o primeiro toque pergunta, o segundo apaga. O caixa
 * do dia recalcula sozinho, porque soma os atendimentos que sobraram.
 */
export default function ApagarAtendimento({
    caixaId,
    atendimento,
    aoApagar,
}: {
    caixaId: string;
    atendimento: AtendimentoDoCaixaData;
    aoApagar: () => void;
}) {
    const [confirmando, setConfirmando] = useState(false);

    if (!confirmando) {
        return (
            <div className="border-t pt-4">
                <Button
                    type="button"
                    variant="ghost"
                    className="text-red-600 hover:text-red-700 dark:text-red-400"
                    onClick={() => setConfirmando(true)}
                >
                    <Trash2 className="size-4" />
                    Apagar lançamento
                </Button>
            </div>
        );
    }

    return (
        <Form
            {...AtendimentoController.destroy.form([caixaId, atendimento.id])}
            options={{ preserveScroll: true }}
            onSuccess={aoApagar}
            className="grid gap-3 border-t pt-4"
        >
            {({ processing }) => (
                <>
                    <p className="text-muted-foreground text-sm">
                        Apagar o lançamento de {atendimento.hora ?? 'sem hora'}{' '}
                        com {atendimento.barbeiro}? Ele sai do caixa do dia e
                        não volta.
                    </p>
                    <div className="flex justify-end gap-2">
                        <Button
                            type="button"
                            variant="outline"
                            onClick={() => setConfirmando(false)}
                        >
                            Voltar
                        </Button>
                        <Button variant="destructive" disabled={processing}>
                            {processing && <Spinner />}
                            Apagar lançamento
                        </Button>
                    </div>
                </>
            )}
        </Form>
    );
}
