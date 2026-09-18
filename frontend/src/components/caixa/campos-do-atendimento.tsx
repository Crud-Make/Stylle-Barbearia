import Campo from '@/components/cadastros/campo';
import { nomesDeFormaPagamento } from '@/lib/formato';

/** Formas de pagamento como opções dos botões do formulário de atendimento. */
export const formasDePagamento = Object.entries(nomesDeFormaPagamento).map(
    ([valor, rotulo]) => ({ valor, rotulo }),
);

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
