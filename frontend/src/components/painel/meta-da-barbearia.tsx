import EditarMeta from '@/components/painel/editar-meta';
import ProgressoDaMeta from '@/components/painel/progresso-da-meta';
import type { ProgressoDaMetaData } from '@/types';

/** Cartão da meta de atendimentos da barbearia inteira no período, com os cortes feitos em cima da barra; o dono edita pelo lápis. */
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
                {podeEditar && (
                    <EditarMeta de="barbearia" progresso={progresso} />
                )}
            </div>
            {progresso !== null && (
                <div className="flex items-baseline gap-2">
                    <span className="text-4xl font-semibold tracking-tight tabular-nums">
                        {progresso.realizados}
                    </span>
                    <span className="text-muted-foreground text-sm">
                        {progresso.realizados === 1 ? 'corte' : 'cortes'} de{' '}
                        {progresso.meta}
                    </span>
                </div>
            )}
            <ProgressoDaMeta
                progresso={progresso}
                semMeta="Sem meta cadastrada para a barbearia."
            />
        </div>
    );
}
