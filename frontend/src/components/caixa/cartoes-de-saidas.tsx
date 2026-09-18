import { Badge } from '@/components/ui/badge';
import { corDeSaida } from '@/lib/cores';
import { emojiDaDespesa, emojiDaForma } from '@/lib/emojis';
import {
    formatarCentavos,
    nomesDeCategoriaDespesa,
    nomesDeFormaPagamento,
} from '@/lib/formato';
import type { SaidaDoCaixaData } from '@/types';

/** Saídas do dia no celular: um cartão por saída, com valor à direita. */
export default function CartoesDeSaidas({
    saidas,
}: {
    saidas: SaidaDoCaixaData[];
}) {
    if (saidas.length === 0) {
        return (
            <div className="bg-card text-muted-foreground rounded-xl border p-6 text-center text-sm shadow-sm">
                Nenhuma saída no dia. 🙌
            </div>
        );
    }

    return (
        <ul className="flex flex-col gap-2">
            {saidas.map((saida) => (
                <li
                    key={saida.id}
                    className="bg-card flex items-start justify-between gap-4 rounded-xl border p-4 shadow-sm"
                >
                    <div className="flex min-w-0 flex-col gap-1">
                        <span className="truncate font-medium">
                            {saida.descricao}
                        </span>
                        <span className="text-muted-foreground text-xs">
                            {saida.hora} · {emojiDaForma[saida.forma]}{' '}
                            {nomesDeFormaPagamento[saida.forma]}
                            {saida.profissional !== null &&
                                ` · ${saida.profissional}`}
                        </span>
                        <div>
                            <Badge variant="outline">
                                {emojiDaDespesa[saida.categoria]}{' '}
                                {nomesDeCategoriaDespesa[saida.categoria]}
                            </Badge>
                        </div>
                    </div>
                    <span
                        className={`font-semibold whitespace-nowrap tabular-nums ${corDeSaida}`}
                    >
                        − {formatarCentavos(saida.valorCentavos)}
                    </span>
                </li>
            ))}
        </ul>
    );
}
