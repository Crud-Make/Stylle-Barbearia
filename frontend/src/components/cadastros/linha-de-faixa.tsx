import { Trash2 } from 'lucide-react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import type { FaixaEmEdicao } from '@/hooks/use-faixas-de-comissao';

/** Uma faixa de comissão: a partir de quantos atendimentos e com qual percentual. */
export default function LinhaDeFaixa({
    faixa,
    indice,
    erro,
    podeRemover,
    aoRemover,
}: {
    faixa: FaixaEmEdicao;
    indice: number;
    erro?: string;
    podeRemover: boolean;
    aoRemover: () => void;
}) {
    const idInicio = `faixa-${faixa.chave}-inicio`;
    const idPercentual = `faixa-${faixa.chave}-percentual`;

    return (
        <div className="flex flex-col gap-1">
            <div className="flex items-end gap-2">
                <div className="grid flex-1 gap-1">
                    <Label htmlFor={idInicio} className="text-xs">
                        A partir de (atendimentos)
                    </Label>
                    <Input
                        id={idInicio}
                        name={`faixas[${indice}][a_partir_de]`}
                        type="number"
                        inputMode="numeric"
                        min={0}
                        step={1}
                        defaultValue={faixa.a_partir_de}
                    />
                </div>
                <div className="grid flex-1 gap-1">
                    <Label htmlFor={idPercentual} className="text-xs">
                        Percentual (%)
                    </Label>
                    <Input
                        id={idPercentual}
                        name={`faixas[${indice}][percentual]`}
                        type="number"
                        inputMode="decimal"
                        min={0}
                        max={100}
                        step="0.01"
                        defaultValue={faixa.percentual}
                    />
                </div>
                <Button
                    type="button"
                    variant="ghost"
                    size="icon"
                    aria-label="Remover faixa"
                    disabled={!podeRemover}
                    onClick={aoRemover}
                >
                    <Trash2 />
                </Button>
            </div>
            <InputError message={erro} />
        </div>
    );
}
