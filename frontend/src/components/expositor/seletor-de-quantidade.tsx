import { Minus, Plus } from 'lucide-react';
import { Button } from '@/components/ui/button';

/** Quantidade com − e + grandes, entre o mínimo e o máximo. */
export default function SeletorDeQuantidade({
    valor,
    minimo = 1,
    maximo,
    aoMudar,
    rotulo,
}: {
    valor: number;
    minimo?: number;
    maximo: number;
    aoMudar: (valor: number) => void;
    rotulo: string;
}) {
    return (
        <div
            className="flex items-center gap-2"
            role="group"
            aria-label={rotulo}
        >
            <Button
                type="button"
                variant="outline"
                size="icon"
                className="size-11"
                disabled={valor <= minimo}
                onClick={() => aoMudar(valor - 1)}
                aria-label={`Diminuir ${rotulo}`}
            >
                <Minus className="size-5" />
            </Button>
            <span
                className="w-10 text-center text-2xl font-semibold tabular-nums"
                aria-live="polite"
            >
                {valor}
            </span>
            <Button
                type="button"
                variant="outline"
                size="icon"
                className="size-11"
                disabled={valor >= maximo}
                onClick={() => aoMudar(valor + 1)}
                aria-label={`Aumentar ${rotulo}`}
            >
                <Plus className="size-5" />
            </Button>
        </div>
    );
}
