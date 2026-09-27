import ReceberFiado from '@/components/fiado/receber-fiado';
import { fiadoAntigo, tempoEmAberto } from '@/lib/fiado';
import { formatarCentavos, formatarData, linkDoWhatsApp } from '@/lib/formato';
import { cn } from '@/lib/utils';
import type { FiadoEmAbertoData } from '@/types';

/** Um fiado em aberto: quem deve, quanto e desde quando, com o WhatsApp e o "Recebi". */
export default function FiadoEmAberto({
    fiado,
    podeReceber,
}: {
    fiado: FiadoEmAbertoData;
    podeReceber: boolean;
}) {
    const antigo = fiadoAntigo(fiado.diasEmAberto);

    return (
        <li
            className={cn(
                'bg-card flex flex-col gap-3 rounded-xl border p-4 shadow-sm',
                antigo && 'border-red-500/40',
            )}
        >
            <div className="flex items-start justify-between gap-3">
                <div className="flex flex-col">
                    <span className="font-semibold">{fiado.cliente}</span>
                    <span
                        className={cn(
                            'text-sm',
                            antigo
                                ? 'text-red-600 dark:text-red-400'
                                : 'text-muted-foreground',
                        )}
                    >
                        {formatarData(fiado.data)} ·{' '}
                        {tempoEmAberto(fiado.diasEmAberto)}
                    </span>
                    {fiado.descricao !== null && (
                        <span className="text-muted-foreground text-sm">
                            {fiado.descricao}
                        </span>
                    )}
                </div>
                <span className="text-xl font-semibold tabular-nums">
                    {formatarCentavos(fiado.valorCentavos)}
                </span>
            </div>
            <div className="flex flex-wrap items-center justify-between gap-2">
                {fiado.telefone !== null ? (
                    <a
                        href={linkDoWhatsApp(fiado.telefone)}
                        target="_blank"
                        rel="noreferrer"
                        className="text-sm font-medium text-emerald-700 hover:underline dark:text-emerald-400"
                    >
                        💬 Chamar no WhatsApp
                    </a>
                ) : (
                    <span className="text-muted-foreground text-sm">
                        Sem WhatsApp no cadastro
                    </span>
                )}
                {podeReceber && <ReceberFiado id={fiado.id} />}
            </div>
        </li>
    );
}
