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
import type {
    BarbeiroNaAgendaData,
    ClienteParaMarcarData,
    ServicoParaMarcarData,
} from '@/types';

export type Vaga = { barbeiro: BarbeiroNaAgendaData; hora: string };

/** Diálogo aberto ao clicar numa vaga livre da grade. */
export default function DialogoDeMarcacao({
    vaga,
    data,
    servicos,
    clientes,
    aoFechar,
}: {
    vaga: Vaga | null;
    data: string;
    servicos: ServicoParaMarcarData[];
    clientes: ClienteParaMarcarData[] | undefined;
    aoFechar: () => void;
}) {
    useClientesAoAbrir(vaga !== null, clientes !== undefined);

    return (
        <Dialog
            open={vaga !== null}
            onOpenChange={(aberto) => !aberto && aoFechar()}
        >
            <DialogContent className="sm:max-w-lg">
                <DialogHeader>
                    <DialogTitle>Marcar com {vaga?.barbeiro.nome}</DialogTitle>
                    <DialogDescription>
                        {formatarDataPorExtenso(data)}
                    </DialogDescription>
                </DialogHeader>
                {vaga && (
                    <FormularioDeMarcacao
                        key={`${vaga.barbeiro.id}-${vaga.hora}`}
                        data={data}
                        barbeiro={vaga.barbeiro}
                        hora={vaga.hora}
                        servicos={servicos}
                        clientes={clientes}
                        aoMarcar={aoFechar}
                    />
                )}
            </DialogContent>
        </Dialog>
    );
}
