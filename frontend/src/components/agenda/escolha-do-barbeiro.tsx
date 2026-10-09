import FotoDoProfissional from '@/components/cadastros/foto-do-profissional';
import { cn } from '@/lib/utils';
import type { BarbeiroNaAgendaData } from '@/types';

/** No celular, a agenda mostra um barbeiro por vez: um botão com o nome de cada um. */
export default function EscolhaDoBarbeiro({
    barbeiros,
    escolhido,
    aoEscolher,
}: {
    barbeiros: BarbeiroNaAgendaData[];
    escolhido: string | null;
    aoEscolher: (barbeiroId: string) => void;
}) {
    return (
        <div className="-mx-4 flex gap-2 overflow-x-auto px-4 pb-1">
            {barbeiros.map((barbeiro) => (
                <button
                    key={barbeiro.id}
                    type="button"
                    onClick={() => aoEscolher(barbeiro.id)}
                    className={cn(
                        'flex shrink-0 items-center gap-2 rounded-full border py-1 pr-3 pl-1 text-sm font-medium',
                        barbeiro.id === escolhido
                            ? 'bg-foreground text-background'
                            : 'text-muted-foreground',
                    )}
                >
                    <FotoDoProfissional
                        nome={barbeiro.nome}
                        fotoUrl={barbeiro.fotoUrl}
                        className="size-6"
                        classeDasIniciais="text-[0.625rem]"
                    />
                    {barbeiro.nome}
                </button>
            ))}
        </div>
    );
}
