import { useState } from 'react';
import Campo from '@/components/cadastros/campo';
import { Toggle } from '@/components/ui/toggle';
import { formasQueEntramNoCaixa, nomesDeFormaPagamento } from '@/lib/formato';

/**
 * Formas de pagamento como opções dos botões (atendimento, alteração, loja e combo): só as que entram
 * no caixa na hora. O fiado é um botão a mais, só no lançamento do atendimento.
 */
export const formasDePagamento = formasQueEntramNoCaixa.map((valor) => ({
    valor,
    rotulo: nomesDeFormaPagamento[valor],
}));

/** Observação livre do atendimento, igual no lançamento e na alteração. */
export function CampoDeObservacao({
    erro,
    inicial,
}: {
    erro?: string;
    inicial?: string | null;
}) {
    return (
        <Campo id="observacao" rotulo="Observação (opcional)" erro={erro}>
            <textarea
                id="observacao"
                name="observacao"
                rows={2}
                defaultValue={inicial ?? undefined}
                className="border-input placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-ring/50 w-full rounded-md border bg-transparent px-3 py-2 text-base shadow-xs outline-none focus-visible:ring-[3px] md:text-sm"
            />
        </Campo>
    );
}

/**
 * Botão "🧒 Infantil": marca o atendimento como corte de criança, para contar no dia e no mês.
 * Vai para o servidor como infantil=1 ou 0.
 */
export function BotaoInfantil({ inicial = false }: { inicial?: boolean }) {
    const [infantil, setInfantil] = useState(inicial);

    return (
        <div className="flex items-center justify-between gap-3 rounded-md border px-3 py-2">
            <input type="hidden" name="infantil" value={infantil ? '1' : '0'} />
            <span className="text-sm">
                <span className="font-medium">🧒 Corte infantil</span>
                <span className="text-muted-foreground block text-xs">
                    Conta nos infantis do dia e do mês
                </span>
            </span>
            <Toggle
                variant="outline"
                pressed={infantil}
                onPressedChange={setInfantil}
                aria-label="Corte infantil"
                className="data-[state=on]:border-sky-500 data-[state=on]:bg-sky-500/15"
            >
                {infantil ? 'Sim' : 'Não'}
            </Toggle>
        </div>
    );
}
