import { Checkbox } from '@/components/ui/checkbox';
import { Label } from '@/components/ui/label';
import { ToggleGroup, ToggleGroupItem } from '@/components/ui/toggle-group';
import type { FiltroDeCategoria } from '@/hooks/use-catalogo-de-servicos';
import { ordemDasCategorias } from '@/hooks/use-catalogo-de-servicos';
import { nomesDeCategoria } from '@/lib/formato';

const opcoes: readonly FiltroDeCategoria[] = ['todas', ...ordemDasCategorias];

const rotulo = (opcao: FiltroDeCategoria): string =>
    opcao === 'todas' ? 'Todas' : nomesDeCategoria[opcao];

/** Abas de categoria e a opção de mostrar os serviços desativados. */
export default function FiltroDoCatalogo({
    categoria,
    aoEscolherCategoria,
    contagem,
    mostrarInativos,
    aoMostrarInativos,
    inativos,
}: {
    categoria: FiltroDeCategoria;
    aoEscolherCategoria: (categoria: FiltroDeCategoria) => void;
    contagem: (categoria: FiltroDeCategoria) => number;
    mostrarInativos: boolean;
    aoMostrarInativos: (mostrar: boolean) => void;
    inativos: number;
}) {
    return (
        <div className="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <ToggleGroup
                type="single"
                variant="outline"
                value={categoria}
                onValueChange={(valor) => {
                    if (valor !== '') {
                        aoEscolherCategoria(valor as FiltroDeCategoria);
                    }
                }}
                aria-label="Filtrar por categoria"
                className="w-full sm:w-auto"
            >
                {opcoes.map((opcao) => (
                    <ToggleGroupItem
                        key={opcao}
                        value={opcao}
                        className="min-w-0 flex-1 shrink gap-1.5 px-2 sm:flex-none sm:px-3"
                    >
                        {rotulo(opcao)}
                        <span className="text-muted-foreground text-xs tabular-nums">
                            {contagem(opcao)}
                        </span>
                    </ToggleGroupItem>
                ))}
            </ToggleGroup>

            <div className="flex items-center gap-2">
                <Checkbox
                    id="mostrar-inativos"
                    checked={mostrarInativos}
                    onCheckedChange={(estado) =>
                        aoMostrarInativos(estado === true)
                    }
                />
                <Label
                    htmlFor="mostrar-inativos"
                    className="gap-1.5 font-normal"
                >
                    Mostrar inativos
                    <span className="text-muted-foreground tabular-nums">
                        ({inativos})
                    </span>
                </Label>
            </div>
        </div>
    );
}
