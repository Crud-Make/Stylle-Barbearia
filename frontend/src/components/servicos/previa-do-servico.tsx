import CartaoDeServico from '@/components/servicos/cartao-de-servico';
import type { PreviaDoServico as Previa } from '@/hooks/use-previa-do-servico';

/** Coluna lateral do formulário (só no desktop): o cartão como vai aparecer na lista. */
export default function PreviaDoServico({ previa }: { previa: Previa }) {
    return (
        <aside
            aria-label="Prévia do serviço"
            className="hidden flex-col gap-3 lg:sticky lg:top-4 lg:flex"
        >
            <span className="text-muted-foreground text-sm font-medium">
                Como aparece na lista
            </span>
            <CartaoDeServico
                nome={previa.nome === '' ? 'Nome do serviço' : previa.nome}
                categoria={previa.categoria}
                preco={previa.preco}
                duracaoMin={previa.duracaoMin}
                ativo={previa.ativo}
                mostrarCategoria
            />
            <p className="text-muted-foreground text-xs">
                O preço é o de tabela: no fechamento do atendimento ele pode ter
                desconto.
            </p>
        </aside>
    );
}
