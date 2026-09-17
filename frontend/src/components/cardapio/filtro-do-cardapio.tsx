import { ToggleGroup, ToggleGroupItem } from '@/components/ui/toggle-group';
import type { FiltroDoCardapio } from '@/lib/cardapio';
import { nomesDeCategoriaDeCorte } from '@/lib/cardapio';

/** Abas de categoria da vitrine, largas para o dedo no tablet. */
export default function FiltroDoCardapio({
    abas,
    filtro,
    aoFiltrar,
}: {
    abas: { filtro: FiltroDoCardapio; quantos: number }[];
    filtro: FiltroDoCardapio;
    aoFiltrar: (filtro: FiltroDoCardapio) => void;
}) {
    return (
        <ToggleGroup
            type="single"
            variant="outline"
            value={filtro}
            onValueChange={(valor) => {
                if (valor !== '') {
                    aoFiltrar(valor as FiltroDoCardapio);
                }
            }}
            aria-label="Filtrar cortes por categoria"
            className="flex w-full flex-wrap justify-start sm:w-auto"
        >
            {abas.map((aba) => (
                <ToggleGroupItem
                    key={aba.filtro}
                    value={aba.filtro}
                    className="h-10 flex-none gap-1.5 px-4"
                >
                    {aba.filtro === 'todos'
                        ? 'Todos'
                        : nomesDeCategoriaDeCorte[aba.filtro]}
                    <span className="text-muted-foreground text-xs tabular-nums">
                        {aba.quantos}
                    </span>
                </ToggleGroupItem>
            ))}
        </ToggleGroup>
    );
}
