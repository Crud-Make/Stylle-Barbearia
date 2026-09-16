import FormularioDeMarcacao from '@/components/agenda/formulario-de-marcacao';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { useClientesAoAbrir } from '@/hooks/use-clientes-ao-abrir';
import { formatarDataPorExtenso } from '@/lib/formato';
import type { AgendaDoDiaData, ClienteParaMarcarData } from '@/types';

/** Onde o formulário abre: numa vaga clicada da grade ou pelo botão "Marcar horário". */
export type Vaga = { barbeiroId: string; hora?: string };

export default function DialogoDeMarcacao({
    vaga,
    agenda,
    clientes,
    aoFechar,
}: {
    vaga: Vaga | null;
    agenda: AgendaDoDiaData;
    clientes: ClienteParaMarcarData[] | undefined;
    aoFechar: () => void;
}) {
    useClientesAoAbrir(vaga !== null, clientes !== undefined);

    return (
        <Dialog
            open={vaga !== null}
            onOpenChange={(aberto) => !aberto && aoFechar()}
        >
            <DialogContent className="sm:max-w-md">
                <DialogHeader>
                    <DialogTitle>Marcar horário</DialogTitle>
                    <DialogDescription>
                        {formatarDataPorExtenso(agenda.data)}
                    </DialogDescription>
                </DialogHeader>
                {vaga && (
                    <FormularioDeMarcacao
                        key={`${vaga.barbeiroId}-${vaga.hora ?? ''}`}
                        agenda={agenda}
                        barbeiroInicial={vaga.barbeiroId}
                        horaInicial={vaga.hora}
                        clientes={clientes}
                        aoMarcar={aoFechar}
                    />
                )}
            </DialogContent>
        </Dialog>
    );
}
