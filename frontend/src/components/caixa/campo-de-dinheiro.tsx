import Campo from '@/components/cadastros/campo';
import { Input } from '@/components/ui/input';

/** Campo de valor em reais: aceita "150", "150,00" ou "1.500,00"; o servidor normaliza. */
export default function CampoDeDinheiro({
    id,
    rotulo,
    dica,
    erro,
    focar = true,
}: {
    id: string;
    rotulo: string;
    dica?: string;
    erro?: string;
    focar?: boolean;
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
                    className="pl-9 tabular-nums"
                    required
                    autoFocus={focar}
                />
            </div>
        </Campo>
    );
}
