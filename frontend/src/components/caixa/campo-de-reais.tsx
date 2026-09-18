import type { ChangeEvent } from 'react';
import Campo from '@/components/cadastros/campo';
import { Input } from '@/components/ui/input';

/** Valor em reais que pode ser opcional e controlado pela tela ("30", "30,00"). */
export default function CampoDeReais({
    id,
    rotulo,
    dica,
    erro,
    valor,
    valorInicial,
    aoMudar,
    obrigatorio = false,
}: {
    id: string;
    rotulo: string;
    dica?: string;
    erro?: string;
    valor?: string;
    /** Valor de partida quando o campo não é controlado (ex.: caixinha na alteração). */
    valorInicial?: string;
    aoMudar?: (valor: string) => void;
    obrigatorio?: boolean;
}) {
    return (
        <Campo id={id} rotulo={rotulo} dica={dica} erro={erro}>
            <div className="relative">
                <span className="text-muted-foreground pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-sm">
                    R$
                </span>
                <Input
                    id={id}
                    name={id}
                    inputMode="decimal"
                    autoComplete="off"
                    placeholder="0,00"
                    className="h-11 pl-9 text-base tabular-nums"
                    required={obrigatorio}
                    value={valor}
                    defaultValue={
                        valor === undefined ? valorInicial : undefined
                    }
                    onChange={
                        aoMudar === undefined
                            ? undefined
                            : (e: ChangeEvent<HTMLInputElement>) =>
                                  aoMudar(e.target.value)
                    }
                    aria-invalid={erro !== undefined}
                />
            </div>
        </Campo>
    );
}
