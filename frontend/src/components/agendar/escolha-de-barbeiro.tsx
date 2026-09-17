import Opcao from '@/components/agendar/opcao';
import type { BarbeiroParaAgendarData } from '@/types';

/** Os barbeiros como cartões com a inicial; o cliente sempre escolhe um. */
export default function EscolhaDeBarbeiro({
    barbeiros,
    escolhido,
    aoEscolher,
}: {
    barbeiros: BarbeiroParaAgendarData[];
    escolhido: string | null;
    aoEscolher: (id: string) => void;
}) {
    return (
        <div className="grid grid-cols-2 gap-2 sm:grid-cols-3">
            {barbeiros.map((barbeiro) => (
                <Opcao
                    key={barbeiro.id}
                    escolhida={barbeiro.id === escolhido}
                    onClick={() => aoEscolher(barbeiro.id)}
                    className="flex items-center gap-3 p-3 text-left"
                >
                    <span
                        aria-hidden
                        className="bg-muted text-foreground flex size-10 shrink-0 items-center justify-center rounded-full font-serif text-lg"
                    >
                        {barbeiro.nome.charAt(0)}
                    </span>
                    <span className="truncate font-medium">
                        {barbeiro.nome}
                    </span>
                </Opcao>
            ))}
        </div>
    );
}
