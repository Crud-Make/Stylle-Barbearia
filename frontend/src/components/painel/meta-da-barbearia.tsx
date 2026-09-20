import EditarMeta from '@/components/painel/editar-meta';
import ProgressoDaMeta from '@/components/painel/progresso-da-meta';
import type { ProgressoDaMetaData } from '@/types';

/** Cartão da meta de atendimentos da barbearia inteira no período; o dono edita pelo lápis. */
export default function MetaDaBarbearia({
    progresso,
    data,
    podeEditar = false,
}: {
    progresso: ProgressoDaMetaData | null;
    data: string;
    podeEditar?: boolean;
}) {
    const nomeDoMes = new Date(`${data}T12:00:00`).toLocaleDateString('pt-BR', {
        month: 'long',
    });

    return (
        <div className="bg-card flex flex-col gap-4 rounded-xl border p-6 shadow-sm">
            <div className="flex flex-wrap items-baseline justify-between gap-2">
                <div className="flex flex-col gap-1">
                    <h3 className="font-semibold">
                        🎯 Meta da barbearia · {nomeDoMes}
                    </h3>
                    {progresso !== null && (
                        <span className="text-muted-foreground text-sm">
                            {progresso.meta} atendimentos · faltam{' '}
                            {progresso.diasUteisRestantes} dias úteis
                        </span>
                    )}
                </div>
                <span className="flex items-center gap-1">
                    {progresso !== null && (
                        <span className="text-sm font-medium">
                            {progresso.realizados} de {progresso.meta}
                        </span>
                    )}
                    {podeEditar && (
                        <EditarMeta de="barbearia" progresso={progresso} />
                    )}
                </span>
            </div>
            <ProgressoDaMeta
                progresso={progresso}
                semMeta="Sem meta cadastrada para a barbearia."
            />
        </div>
    );
}
