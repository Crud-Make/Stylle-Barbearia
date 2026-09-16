import CaixaDeMarcacao from '@/components/cadastros/caixa-de-marcacao';
import Campo from '@/components/cadastros/campo';
import CampoDeSelecao from '@/components/cadastros/campo-de-selecao';
import { Input } from '@/components/ui/input';
import { nomesDeCategoria } from '@/lib/formato';
import { categoriasDeServico } from '@/schemas/cadastros/servico';
import type { ServicoData } from '@/types';

/** Rótulo curto dentro do campo, à esquerda ("R$") ou à direita ("min"). */
function Afixo({ texto, lado }: { texto: string; lado: 'left' | 'right' }) {
    return (
        <span
            className={`text-muted-foreground pointer-events-none absolute top-1/2 -translate-y-1/2 text-sm ${lado === 'left' ? 'left-3' : 'right-3'}`}
        >
            {texto}
        </span>
    );
}

/** Dados do serviço: nome, categoria, preço de tabela, duração e situação. */
export default function CamposDoServico({
    servico,
    erros,
}: {
    servico: ServicoData | null;
    erros: Record<string, string | undefined>;
}) {
    return (
        <>
            <Campo id="nome" rotulo="Nome" erro={erros.nome}>
                <Input
                    id="nome"
                    name="nome"
                    defaultValue={servico?.nome}
                    placeholder="Ex.: Corte degradê"
                    required
                    autoFocus
                />
            </Campo>

            <div className="grid gap-6 sm:grid-cols-3">
                <CampoDeSelecao
                    id="categoria"
                    rotulo="Categoria"
                    erro={erros.categoria}
                    opcoes={categoriasDeServico}
                    nomes={nomesDeCategoria}
                    valorInicial={servico?.categoria ?? 'comum'}
                />

                <Campo id="preco" rotulo="Preço de tabela" erro={erros.preco}>
                    <div className="relative">
                        <Afixo texto="R$" lado="left" />
                        <Input
                            id="preco"
                            name="preco"
                            type="number"
                            inputMode="decimal"
                            min={0}
                            step="0.01"
                            placeholder="0.00"
                            defaultValue={servico?.preco}
                            className="pl-9 tabular-nums"
                            required
                        />
                    </div>
                </Campo>

                <Campo
                    id="duracao_min"
                    rotulo="Duração"
                    erro={erros.duracao_min}
                >
                    <div className="relative">
                        <Input
                            id="duracao_min"
                            name="duracao_min"
                            type="number"
                            inputMode="numeric"
                            min={1}
                            step={1}
                            placeholder="30"
                            defaultValue={servico?.duracao_min}
                            className="pr-12 tabular-nums"
                            required
                        />
                        <Afixo texto="min" lado="right" />
                    </div>
                </Campo>
            </div>

            <CaixaDeMarcacao
                id="ativo"
                rotulo="Ativo (aparece para lançar atendimentos)"
                marcadaInicialmente={servico?.ativo ?? true}
            />
        </>
    );
}
