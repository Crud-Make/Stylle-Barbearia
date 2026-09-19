import { useState } from 'react';
import InputError from '@/components/input-error';
import { Label } from '@/components/ui/label';
import { formatarCentavos } from '@/lib/formato';
import { cn } from '@/lib/utils';
import type { ComboData } from '@/types';

/** Os combos do Clube de Vantagens em cartões para tocar; o escolhido vai no plano_id. */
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
            <Label>Combo</Label>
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
                            {combo.usos} {combo.servico.toLowerCase()}
                            {combo.usos > 1 ? 's' : ''} ·{' '}
                            {formatarCentavos(combo.precoCentavos)}
                        </span>
                    </button>
                ))}
            </div>
            <InputError message={erro} />
        </div>
    );
}
