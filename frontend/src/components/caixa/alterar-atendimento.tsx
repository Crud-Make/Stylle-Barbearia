import { Pencil } from 'lucide-react';
import { useState } from 'react';
import ApagarAtendimento from '@/components/caixa/apagar-atendimento';
import FormularioDeAlteracao from '@/components/caixa/formulario-de-alteracao';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import type { AtendimentoDoCaixaData, OpcoesDeAtendimentoData } from '@/types';

/** Quem pode corrigir o lançamento enquanto o caixa do dia está aberto. */
export type EdicaoDoCaixa = {
    caixaId: string;
    opcoes: OpcoesDeAtendimentoData;
};

/** Canetinha do atendimento: abre o lançamento preenchido; o caixa recalcula ao salvar. */
export default function AlterarAtendimento({
    atendimento,
    edicao,
}: {
    atendimento: AtendimentoDoCaixaData;
    edicao: EdicaoDoCaixa;
}) {
    const [aberto, setAberto] = useState(false);

    return (
        <Dialog open={aberto} onOpenChange={setAberto}>
            <DialogTrigger asChild>
                <Button
                    variant="ghost"
                    size="icon"
                    className="size-8"
                    aria-label={`Alterar atendimento de ${atendimento.hora ?? ''} com ${atendimento.barbeiro}`}
                >
                    <Pencil className="size-4" />
                </Button>
            </DialogTrigger>
            <DialogContent className="max-h-[92dvh] overflow-y-auto sm:max-w-2xl">
                <DialogHeader>
                    <DialogTitle>Alterar atendimento</DialogTitle>
                    <DialogDescription>
                        {atendimento.hora ?? 'Sem hora'} ·{' '}
                        {atendimento.barbeiro} · {atendimento.cliente}. O caixa
                        do dia recalcula ao salvar.
                    </DialogDescription>
                </DialogHeader>
                {aberto && (
                    <>
                        <FormularioDeAlteracao
                            caixaId={edicao.caixaId}
                            atendimento={atendimento}
                            opcoes={edicao.opcoes}
                            aoSalvar={() => setAberto(false)}
                        />
                        <ApagarAtendimento
                            caixaId={edicao.caixaId}
                            atendimento={atendimento}
                            aoApagar={() => setAberto(false)}
                        />
                    </>
                )}
            </DialogContent>
        </Dialog>
    );
}
