import { useState } from 'react';
import InputError from '@/components/input-error';
import { Label } from '@/components/ui/label';
import { formatarCentavos } from '@/lib/formato';
import { cn } from '@/lib/utils';
import type { ComboData } from '@/types';

/** "4 cabelos · R$ 100" no combo; "4× Barba + 4× Cabelo · mensal · R$ 200" no plano mensal. */
function detalhe(combo: ComboData): string {
    const preco = formatarCentavos(combo.precoCentavos);

    if (combo.mensal) {
        return `${combo.servico} · mensal · ${preco}`;
    }

    return `${combo.usos} ${combo.servico.toLowerCase()}${combo.usos > 1 ? 's' : ''} · ${preco}`;
}

/** Plano VIP: só demonstração (docs/negocio.md, 05/10), não se vende. */
function VipEmBreve() {
    return (
        <div
            aria-disabled="true"
            className="flex flex-col items-start rounded-lg border border-dashed border-amber-500/60 px-3 py-2.5 text-left text-sm opacity-70"
        >
            <span className="font-medium">⭐ Plano VIP</span>
            <span className="text-muted-foreground">Em breve</span>
        </div>
    );
}

/** Os combos e planos em cartões para tocar; o escolhido vai no plano_id. O VIP é só demonstração. */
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
                            🎟️ {combo.nome.replace('Combo ', '')}
                        </span>
                        <span className="text-muted-foreground tabular-nums">
                            {detalhe(combo)}
                        </span>
                    </button>
                ))}
                <VipEmBreve />
            </div>
            <InputError message={erro} />
        </div>
    );
}
