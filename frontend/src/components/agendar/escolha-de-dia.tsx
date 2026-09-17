import Opcao from '@/components/agendar/opcao';
import { trabalhaNoDia } from '@/lib/agendar';
import { hojeIso, partesDoDia, somarDias } from '@/lib/datas';

function rotulo(iso: string, hoje: string): string {
    if (iso === hoje) {
        return 'Hoje';
    }

    return iso === somarDias(hoje, 1) ? 'Amanhã' : partesDoDia(iso).semana;
}

/** Faixa rolável com os dias abertos; os de folga do barbeiro ficam apagados. */
export default function EscolhaDeDia({
    dias,
    diasDaSemana,
    escolhido,
    aoEscolher,
}: {
    dias: string[];
    diasDaSemana: number[];
    escolhido: string | null;
    aoEscolher: (iso: string) => void;
}) {
    const hoje = hojeIso();

    return (
        <div className="-mx-4 flex snap-x [scrollbar-width:none] gap-2 overflow-x-auto px-4 pb-1">
            {dias.map((iso) => {
                const mes = new Date(`${iso}T12:00:00`)
                    .toLocaleDateString('pt-BR', { month: 'short' })
                    .replace('.', '');

                return (
                    <Opcao
                        key={iso}
                        escolhida={iso === escolhido}
                        disabled={!trabalhaNoDia(iso, diasDaSemana)}
                        onClick={() => aoEscolher(iso)}
                        aria-label={`${rotulo(iso, hoje)}, ${partesDoDia(iso).dia} de ${mes}`}
                        className="flex w-16 shrink-0 snap-start flex-col items-center gap-0.5 py-2.5"
                    >
                        <span className="text-[0.7rem] font-medium uppercase opacity-70">
                            {rotulo(iso, hoje)}
                        </span>
                        <span className="text-xl leading-none font-semibold tabular-nums">
                            {partesDoDia(iso).dia}
                        </span>
                        <span className="text-[0.7rem] opacity-70">{mes}</span>
                    </Opcao>
                );
            })}
        </div>
    );
}
