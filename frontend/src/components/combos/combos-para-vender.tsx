import { useState } from 'react';
import InputError from '@/components/input-error';
import { Label } from '@/components/ui/label';
import { formatarCentavos } from '@/lib/formato';
import { cn } from '@/lib/utils';
import type { ComboData } from '@/types';
import { emojiDoPlano } from '@/lib/planos';

/** "4 atendimentos (Barba e Cabelo) · R$ 200 · R$ 50 cada"; no combo, "4 cabelos · R$ 100". */
function detalhe(combo: ComboData): string {
    const preco = formatarCentavos(combo.precoCentavos);

    if (combo.mensal) {
        const cada = formatarCentavos(
            Math.round(combo.precoCentavos / Math.max(1, combo.usos)),
        );

        return `${combo.servico} · ${preco} · ${cada} cada`;
    }

    return `${combo.usos} ${combo.servico.toLowerCase()}${combo.usos > 1 ? 's' : ''} · ${preco}`;
}

/** Os planos à venda em cartões para tocar; o escolhido vai no plano_id. */
export default function CombosParaVender({
    combos,
    aoEscolher,
    erro,
}: {
    combos: ComboData[];
    aoEscolher: (combo: ComboData) => void;
    erro?: string;
}) {
    const [escolhido, setEscolhido] = useState<string>('');

    return (
        <div className="grid gap-2">
            <Label>Combo ou plano</Label>
            <input type="hidden" name="plano_id" value={escolhido} />
            <div className="grid grid-cols-2 gap-2">
                {combos.map((combo) => (
                    <button
                        key={combo.id}
                        type="button"
                        aria-pressed={escolhido === combo.id}
                        onClick={() => {
                            setEscolhido(combo.id);
                            aoEscolher(combo);
                        }}
                        className={cn(
                            'hover:bg-accent flex flex-col items-start rounded-lg border px-3 py-2.5 text-left text-sm',
                            escolhido === combo.id &&
                                'border-primary ring-primary ring-1',
                        )}
                    >
                        <span className="font-medium">
                            {emojiDoPlano(combo.nome)}{' '}
                            {combo.nome.replace('Combo ', '')}
                        </span>
                        <span className="text-muted-foreground tabular-nums">
                            {detalhe(combo)}
                        </span>
                    </button>
                ))}
            </div>
            <InputError message={erro} />
        </div>
    );
}
