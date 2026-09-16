import { useState } from 'react';
import InputError from '@/components/input-error';
import { Label } from '@/components/ui/label';
import { ToggleGroup, ToggleGroupItem } from '@/components/ui/toggle-group';
import { cn } from '@/lib/utils';

export type Opcao = { valor: string; rotulo: string };

export const classeDeBotaoGrande =
    'border-input h-12 min-w-[6.5rem] flex-1 rounded-md border px-4 text-base shadow-none data-[state=on]:border-primary data-[state=on]:bg-primary data-[state=on]:text-primary-foreground';

/** Escolha única em botões grandes, bons de tocar no celular; o valor vai num input escondido. */
export default function EscolhaEmBotoes({
    nome,
    rotulo,
    opcoes,
    valorInicial = '',
    erro,
}: {
    nome: string;
    rotulo: string;
    opcoes: Opcao[];
    valorInicial?: string;
    erro?: string;
}) {
    const [valor, setValor] = useState(valorInicial);

    return (
        <div className="grid gap-2">
            <Label>{rotulo}</Label>
            <ToggleGroup
                type="single"
                value={valor}
                onValueChange={(novo) => novo !== '' && setValor(novo)}
                className="flex flex-wrap gap-2"
                aria-label={rotulo}
            >
                {opcoes.map((opcao) => (
                    <ToggleGroupItem
                        key={opcao.valor}
                        value={opcao.valor}
                        className={cn(classeDeBotaoGrande)}
                    >
                        {opcao.rotulo}
                    </ToggleGroupItem>
                ))}
            </ToggleGroup>
            <input type="hidden" name={nome} value={valor} />
            <InputError message={erro} />
        </div>
    );
}
