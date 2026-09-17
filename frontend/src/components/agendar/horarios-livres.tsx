import Opcao from '@/components/agendar/opcao';
import { Skeleton } from '@/components/ui/skeleton';

/** Os horários em que tudo o que foi escolhido cabe; carregando, mostra o espaço deles. */
export default function HorariosLivres({
    horarios,
    carregando,
    escolhido,
    aoEscolher,
}: {
    horarios: string[] | undefined;
    carregando: boolean;
    escolhido: string | null;
    aoEscolher: (hora: string) => void;
}) {
    if (carregando || horarios === undefined) {
        return (
            <div className="grid grid-cols-4 gap-2" aria-busy>
                {Array.from({ length: 8 }, (_, i) => (
                    <Skeleton key={i} className="h-11 rounded-lg" />
                ))}
            </div>
        );
    }

    if (horarios.length === 0) {
        return (
            <p className="text-muted-foreground rounded-lg border border-dashed p-4 text-center text-sm">
                Nenhum horário livre neste dia. Tente outro dia ou outro
                barbeiro.
            </p>
        );
    }

    return (
        <div className="grid grid-cols-4 gap-2">
            {horarios.map((hora) => (
                <Opcao
                    key={hora}
                    escolhida={hora === escolhido}
                    onClick={() => aoEscolher(hora)}
                    className="h-11 text-sm font-medium tabular-nums"
                >
                    {hora}
                </Opcao>
            ))}
        </div>
    );
}
