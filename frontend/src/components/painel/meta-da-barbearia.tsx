import ProgressoDaMeta from '@/components/painel/progresso-da-meta';
import type { ProgressoDaMetaData } from '@/types';

/** Cartão da meta de atendimentos da barbearia inteira no período. */
export default function MetaDaBarbearia({
    progresso,
    data,
}: {
    progresso: ProgressoDaMetaData | null;
    data: string;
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
                {progresso !== null && (
                    <span className="text-sm font-medium">
                        {progresso.realizados} de {progresso.meta}
                    </span>
                )}
            </div>
            <ProgressoDaMeta
                progresso={progresso}
                semMeta="Sem meta cadastrada para a barbearia."
            />
        </div>
    );
}
