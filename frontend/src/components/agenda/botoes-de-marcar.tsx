import { Plus, Zap } from 'lucide-react';
import { toast } from 'sonner';
import type { Vaga } from '@/components/agenda/dialogo-de-marcacao';
import { Button } from '@/components/ui/button';
import { primeiraVaga, proximaFaixa } from '@/lib/agenda';
import { hojeIso, minutoDoDia } from '@/lib/datas';
import type { AgendaDoDiaData } from '@/types';

/**
 * "Marcar horário" abre o formulário no primeiro barbeiro que atende. "Encaixe" (só hoje) abre já na
 * primeira vaga livre a partir de agora, com qualquer barbeiro, para o cliente que chegou sem hora.
 */
export default function BotoesDeMarcar({
    agenda,
    aoAbrir,
}: {
    agenda: AgendaDoDiaData;
    aoAbrir: (vaga: Vaga) => void;
}) {
    const primeiroQueAtende = agenda.barbeiros.find((b) => b.inicio !== null);

    if (!primeiroQueAtende) {
        return null;
    }

    function encaixar() {
        const vaga = primeiraVaga(
            agenda.barbeiros,
            agenda.horarios,
            proximaFaixa(minutoDoDia()),
        );

        if (vaga === null) {
            toast.info('Não sobrou vaga livre hoje.');

            return;
        }

        aoAbrir(vaga);
    }

    return (
        <>
            {agenda.data === hojeIso() && (
                <Button variant="outline" onClick={encaixar}>
                    <Zap />
                    Encaixe
                </Button>
            )}
            <Button
                onClick={() => aoAbrir({ barbeiroId: primeiroQueAtende.id })}
            >
                <Plus />
                Marcar horário
            </Button>
        </>
    );
}
