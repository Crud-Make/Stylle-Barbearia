import VagaLivre from '@/components/agenda/vaga-livre';
import type { SituacaoDaFaixa } from '@/lib/agenda';
import { cn } from '@/lib/utils';

/** Uma faixa de 15 min sem cliente: fora da jornada ou vaga livre (clica para marcar, solta para remarcar). */
export default function CelulaDaAgenda({
    situacao,
    hora,
    barbeiro,
    linha,
    coluna,
    aoMarcar,
    aoSoltar,
}: {
    situacao: SituacaoDaFaixa;
    hora: string;
    barbeiro: string;
    linha: number;
    coluna: number;
    aoMarcar?: () => void;
    aoSoltar?: (horarioId: string) => void;
}) {
    const lugar = { gridRow: linha, gridColumn: coluna };
    const borda = cn(
        'border-b border-l',
        hora.endsWith(':00') && 'border-b-border/40',
    );

    if (situacao === 'fora') {
        return <div style={lugar} className={cn(borda, 'bg-muted/40')} />;
    }

    if (aoMarcar === undefined) {
        return <div style={lugar} className={borda} />;
    }

    return (
        <VagaLivre
            lugar={lugar}
            borda={borda}
            hora={hora}
            barbeiro={barbeiro}
            aoMarcar={aoMarcar}
            aoSoltar={aoSoltar}
        />
    );
}
