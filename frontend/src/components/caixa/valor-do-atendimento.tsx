import CampoDeReais from '@/components/caixa/campo-de-reais';
import { formatarCentavos } from '@/lib/formato';
import { centavosDoTexto } from '@/lib/reais-digitados';

function dicaDoValor(tabela: number, valor: string): string | undefined {
    const cobrado = centavosDoTexto(valor);

    if (tabela === 0) {
        return undefined;
    }

    const desconto =
        cobrado !== null && cobrado < tabela
            ? ` · desconto de ${formatarCentavos(tabela - cobrado)}`
            : '';

    return `Tabela: ${formatarCentavos(tabela)}${desconto}`;
}

/** Valor cobrado (sugerido pela soma da tabela, editável para desconto) e caixinha opcional. */
export default function ValorDoAtendimento({
    tabela,
    valor,
    aoMudar,
    erros,
    caixinhaInicial,
}: {
    tabela: number;
    valor: string;
    aoMudar: (valor: string) => void;
    caixinhaInicial?: string;
    erros: Record<string, string | undefined>;
}) {
    return (
        <div className="grid gap-4 sm:grid-cols-2">
            <CampoDeReais
                id="valor"
                rotulo="Valor cobrado"
                obrigatorio
                valor={valor}
                aoMudar={aoMudar}
                dica={dicaDoValor(tabela, valor)}
                erro={erros.valor}
            />
            <CampoDeReais
                id="caixinha"
                rotulo="Caixinha (opcional)"
                valorInicial={caixinhaInicial}
                erro={erros.caixinha}
            />
        </div>
    );
}
