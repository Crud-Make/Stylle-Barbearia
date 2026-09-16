import InputError from '@/components/input-error';
import { Label } from '@/components/ui/label';
import { ToggleGroup, ToggleGroupItem } from '@/components/ui/toggle-group';
import { classeDeBotaoGrande } from '@/components/caixa/escolha-em-botoes';
import { formatarCentavos, nomesDeCategoria } from '@/lib/formato';
import { cn } from '@/lib/utils';
import type { CategoriaServico, OpcaoDeServicoData } from '@/types';

/** Um ou mais serviços feitos, agrupados por categoria, com o preço de tabela em cada botão. */
export default function EscolhaDeServicos({
    servicos,
    escolhidos,
    aoMudar,
    erro,
}: {
    servicos: OpcaoDeServicoData[];
    escolhidos: string[];
    aoMudar: (ids: string[]) => void;
    erro?: string;
}) {
    const categorias = [...new Set(servicos.map((s) => s.categoria))];

    return (
        <div className="grid gap-3">
            <Label>Serviços</Label>
            {servicos.length === 0 && (
                <p className="text-muted-foreground text-sm">
                    Nenhum serviço ativo. O dono cadastra em Serviços.
                </p>
            )}
            {categorias.map((categoria) => (
                <div key={categoria} className="grid gap-1.5">
                    {categorias.length > 1 && (
                        <span className="text-muted-foreground text-xs font-medium uppercase">
                            {nomesDeCategoria[categoria as CategoriaServico] ??
                                categoria}
                        </span>
                    )}
                    <ToggleGroup
                        type="multiple"
                        value={escolhidos}
                        onValueChange={aoMudar}
                        className="grid grid-cols-2 gap-2 sm:grid-cols-3"
                    >
                        {servicos
                            .filter((s) => s.categoria === categoria)
                            .map((servico) => (
                                <ToggleGroupItem
                                    key={servico.id}
                                    value={servico.id}
                                    className={cn(
                                        classeDeBotaoGrande,
                                        'h-auto min-h-14 flex-col items-start gap-0 px-3 py-2 text-left',
                                    )}
                                >
                                    <span className="w-full truncate text-sm font-medium">
                                        {servico.nome}
                                    </span>
                                    <span className="text-xs tabular-nums opacity-80">
                                        {formatarCentavos(
                                            servico.precoCentavos,
                                        )}
                                    </span>
                                </ToggleGroupItem>
                            ))}
                    </ToggleGroup>
                </div>
            ))}
            {escolhidos.map((id) => (
                <input key={id} type="hidden" name="servicos[]" value={id} />
            ))}
            <InputError message={erro} />
        </div>
    );
}
