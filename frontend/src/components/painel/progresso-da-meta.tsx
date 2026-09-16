import type { ProgressoDaMetaData } from '@/types';

/** Barra e contas da meta do período: quanto foi feito, quanto falta e o ritmo para bater. */
export default function ProgressoDaMeta({
    progresso,
    semMeta,
}: {
    progresso: ProgressoDaMetaData | null;
    semMeta: string;
}) {
    if (progresso === null) {
        return <p className="text-muted-foreground text-sm">{semMeta}</p>;
    }

    const percentual = Math.min(
        100,
        Math.round((progresso.realizados / progresso.meta) * 100),
    );
    const periodo = progresso.periodo === 'mensal' ? 'no mês' : 'na semana';

    return (
        <div className="flex flex-col gap-3">
            <div
                className="bg-border h-2 overflow-hidden rounded-full"
                role="progressbar"
                aria-valuemin={0}
                aria-valuemax={progresso.meta}
                aria-valuenow={progresso.realizados}
            >
                <div
                    className="bg-primary h-2 rounded-full"
                    style={{ width: `${percentual}%` }}
                />
            </div>
            <div className="text-muted-foreground flex flex-wrap justify-between gap-x-6 gap-y-1 text-sm">
                <span>
                    <strong className="text-foreground font-semibold">
                        {progresso.realizados} de {progresso.meta}
                    </strong>{' '}
                    {periodo} · faltam {progresso.faltam}
                </span>
                <span>
                    Para bater a meta:{' '}
                    <strong className="text-foreground font-semibold">
                        {progresso.metaDeHoje} por dia
                    </strong>
                </span>
            </div>
        </div>
    );
}
