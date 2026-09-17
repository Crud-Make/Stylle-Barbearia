import InputError from '@/components/input-error';
import { classeDeBotaoGrande } from '@/components/caixa/escolha-em-botoes';
import { Label } from '@/components/ui/label';
import { ToggleGroup, ToggleGroupItem } from '@/components/ui/toggle-group';
import { emojiDaBebida } from '@/lib/emojis';
import { formatarCentavos } from '@/lib/formato';
import { cn } from '@/lib/utils';
import type { BebidaDoExpositorData } from '@/types';

/** Estoque como se fala: "1 em estoque", "Sem estoque". */
export function textoDeEstoque(estoque: number): string {
    return estoque === 0 ? 'Sem estoque' : `${estoque} em estoque`;
}

/** Uma bebida em botões grandes com preço e estoque; sem estoque fica desabilitada. */
export default function EscolhaDeBebida({
    bebidas,
    escolhida,
    aoEscolher,
    erro,
}: {
    bebidas: BebidaDoExpositorData[];
    escolhida: string;
    aoEscolher: (id: string) => void;
    erro?: string;
}) {
    return (
        <div className="grid gap-2">
            <Label>Bebida</Label>
            <ToggleGroup
                type="single"
                value={escolhida}
                onValueChange={(id) => id !== '' && aoEscolher(id)}
                className="grid grid-cols-2 gap-2 sm:grid-cols-3"
                aria-label="Bebida"
            >
                {bebidas.map((bebida) => (
                    <ToggleGroupItem
                        key={bebida.id}
                        value={bebida.id}
                        disabled={bebida.estoque === 0}
                        className={cn(
                            classeDeBotaoGrande,
                            'h-auto min-h-16 flex-col items-start gap-0 px-3 py-2 text-left',
                        )}
                    >
                        <span className="w-full truncate text-sm font-medium">
                            {emojiDaBebida(bebida.nome)} {bebida.nome}
                        </span>
                        <span className="text-sm tabular-nums">
                            {formatarCentavos(bebida.precoCentavos)}
                        </span>
                        <span className="text-xs tabular-nums opacity-80">
                            {textoDeEstoque(bebida.estoque)}
                        </span>
                    </ToggleGroupItem>
                ))}
            </ToggleGroup>
            <input type="hidden" name="produto_id" value={escolhida} />
            <InputError message={erro} />
        </div>
    );
}
