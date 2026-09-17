import { PASSO_MIN } from '@/lib/agenda';
import { minutoDoDia } from '@/lib/datas';

/** Linha da hora atual atravessando a grade; só aparece hoje e dentro do horário da grade. */
export default function LinhaDoAgora({
    inicioDaGrade,
    faixas,
}: {
    inicioDaGrade: number;
    faixas: number;
}) {
    const passados = minutoDoDia() - inicioDaGrade;

    if (passados < 0 || passados >= faixas * PASSO_MIN) {
        return null;
    }

    const linha = Math.floor(passados / PASSO_MIN);

    return (
        <div
            aria-hidden
            style={{ gridRow: linha + 2, gridColumn: '2 / -1' }}
            className="pointer-events-none relative z-[5]"
        >
            <div
                className="absolute inset-x-0 flex items-center"
                style={{
                    top: `${((passados % PASSO_MIN) / PASSO_MIN) * 100}%`,
                }}
            >
                <span className="bg-destructive -ml-1 size-2 rounded-full" />
                <span className="bg-destructive h-px flex-1" />
            </div>
        </div>
    );
}
