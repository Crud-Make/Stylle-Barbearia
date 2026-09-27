import {
    ganhoBruto,
    ordenarPorRecebe,
    PARTES_DO_ACERTO,
    reguaDoAcerto,
} from '@/lib/acerto';
import { corDoSaldo } from '@/lib/cores';
import { formatarCentavos } from '@/lib/formato';
import { larguraDaParte } from '@/lib/graficos';
import { cn } from '@/lib/utils';
import type { AcertoDoBarbeiroData } from '@/types';

/** Legenda das três partes: o quadradinho na cor da parte, o texto na cor normal. */
function LegendaDoAcerto() {
    return (
        <div className="text-muted-foreground flex flex-wrap gap-x-4 gap-y-1 text-xs">
            {PARTES_DO_ACERTO.map((parte) => (
                <span key={parte.chave} className="flex items-center gap-1.5">
                    <span
                        aria-hidden="true"
                        className={cn('size-2.5 rounded-sm', parte.cor)}
                    />
                    {parte.nome}
                </span>
            ))}
        </div>
    );
}

/** A barra de um barbeiro: as três partes empilhadas na régua comum, com o valor ao passar o dedo. */
function BarraDoBarbeiro({
    acerto,
    regua,
}: {
    acerto: AcertoDoBarbeiroData;
    regua: number;
}) {
    return (
        <li className="flex flex-col gap-1.5">
            <div className="flex items-baseline gap-2 text-sm">
                <span className="grow font-medium">{acerto.nome}</span>
                {acerto.valesCentavos > 0 && (
                    <span className="text-muted-foreground text-xs">
                        − {formatarCentavos(acerto.valesCentavos)} de vales
                    </span>
                )}
                <span
                    className={cn(
                        'font-semibold tabular-nums',
                        corDoSaldo(acerto.aReceberCentavos),
                    )}
                >
                    {formatarCentavos(acerto.aReceberCentavos)}
                </span>
            </div>
            <div
                className="bg-muted flex h-3 gap-0.5 overflow-hidden rounded-full"
                style={{ width: larguraDaParte(ganhoBruto(acerto), regua) }}
                role="img"
                aria-label={`${acerto.nome}: ${PARTES_DO_ACERTO.map((parte) => `${parte.nome} ${formatarCentavos(acerto[parte.chave])}`).join(', ')}`}
            >
                {PARTES_DO_ACERTO.filter(
                    (parte) => acerto[parte.chave] > 0,
                ).map((parte) => (
                    <div
                        key={parte.chave}
                        className={cn('h-3', parte.cor)}
                        style={{
                            flexGrow: acerto[parte.chave],
                            flexBasis: 0,
                        }}
                        title={`${parte.nome}: ${formatarCentavos(acerto[parte.chave])}`}
                    />
                ))}
            </div>
        </li>
    );
}

/** Quanto cada barbeiro recebe no mês, em barras na mesma régua, de quem mais recebe para quem menos. */
export default function AcertoEmBarras({
    acertos,
}: {
    acertos: AcertoDoBarbeiroData[];
}) {
    const regua = reguaDoAcerto(acertos);

    return (
        <div className="flex flex-col gap-3">
            <LegendaDoAcerto />
            <ul className="flex flex-col gap-3">
                {ordenarPorRecebe(acertos).map((acerto) => (
                    <BarraDoBarbeiro
                        key={acerto.id}
                        acerto={acerto}
                        regua={regua}
                    />
                ))}
            </ul>
        </div>
    );
}
