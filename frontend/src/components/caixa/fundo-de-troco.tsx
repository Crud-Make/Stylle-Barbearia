import { useState } from 'react';
import Campo from '@/components/cadastros/campo';
import { Input } from '@/components/ui/input';
import { centavosNoCampo, FUNDOS_RAPIDOS } from '@/lib/abertura-do-caixa';
import { formatarCentavos } from '@/lib/formato';
import { cn } from '@/lib/utils';

/** Fundo de troco da abertura: campo grande em reais e os valores de sempre a um toque. */
export default function FundoDeTroco({ erro }: { erro?: string }) {
    const [valor, setValor] = useState('');

    return (
        <Campo
            id="valor_abertura"
            rotulo="Fundo de troco"
            dica="Dinheiro que já está na gaveta. Pode ser zero."
            erro={erro}
        >
            <div className="relative">
                <span className="text-muted-foreground pointer-events-none absolute top-1/2 left-4 -translate-y-1/2 text-lg">
                    R$
                </span>
                <Input
                    id="valor_abertura"
                    name="valor_abertura"
                    inputMode="decimal"
                    autoComplete="off"
                    placeholder="0,00"
                    className="h-14 pl-12 text-2xl font-semibold tabular-nums md:text-2xl"
                    required
                    autoFocus
                    value={valor}
                    onChange={(evento) => setValor(evento.target.value)}
                />
            </div>
            <div className="flex flex-wrap gap-2" aria-label="Valores rápidos">
                {FUNDOS_RAPIDOS.map((centavos) => {
                    const noCampo = centavosNoCampo(centavos);

                    return (
                        <button
                            key={centavos}
                            type="button"
                            onClick={() => setValor(noCampo)}
                            aria-pressed={valor === noCampo}
                            className={cn(
                                'rounded-full border px-4 py-1.5 text-sm font-medium tabular-nums transition-colors',
                                valor === noCampo
                                    ? 'border-emerald-500 bg-emerald-500/10 text-emerald-700 dark:text-emerald-300'
                                    : 'hover:bg-muted',
                            )}
                        >
                            {formatarCentavos(centavos)}
                        </button>
                    );
                })}
            </div>
        </Campo>
    );
}
