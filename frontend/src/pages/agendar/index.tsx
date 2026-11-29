import { Head, usePage } from '@inertiajs/react';
import AgendamentoConfirmado from '@/components/agendar/agendamento-confirmado';
import PassosDoAgendamento from '@/components/agendar/passos-do-agendamento';
import PixDoLink from '@/components/agendar/pix-do-link';
import { useMarca } from '@/hooks/use-marca';
import type {
    AgendamentoConfirmadoData,
    PaginaDeAgendarData,
    PixDoLinkData,
} from '@/types';

/** Link público: o cliente escolhe barbeiro, serviços, dia e horário e marca sem login. */
export default function Agendar({
    pagina,
    horarios,
}: {
    pagina: PaginaDeAgendarData;
    horarios?: string[];
}) {
    const { flash } = usePage();
    const agendado = flash.agendado as AgendamentoConfirmadoData | undefined;
    const pix = flash.pix as PixDoLinkData | undefined;
    const marca = useMarca();

    return (
        <>
            <Head title="Agende seu horário" />

            <main className="bg-background text-foreground min-h-svh">
                <div className="mx-auto flex w-full max-w-xl flex-col gap-8 px-4 pt-8 pb-16">
                    <header className="flex flex-col items-center gap-3 text-center">
                        <img
                            src={marca.logo}
                            alt={marca.nomeCompleto}
                            className={`h-auto w-36 ${marca.inverterNoEscuro}`}
                        />
                        {!agendado && !pix && (
                            <p className="text-muted-foreground text-sm">
                                Agende seu horário em poucos toques.
                            </p>
                        )}
                    </header>

                    {pix ? (
                        <PixDoLink inicial={pix} />
                    ) : agendado ? (
                        <AgendamentoConfirmado agendamento={agendado} />
                    ) : (
                        <PassosDoAgendamento
                            pagina={pagina}
                            horarios={horarios}
                        />
                    )}
                </div>
            </main>
        </>
    );
}
