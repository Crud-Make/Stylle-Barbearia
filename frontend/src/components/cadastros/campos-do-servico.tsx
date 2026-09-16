import CaixaDeMarcacao from '@/components/cadastros/caixa-de-marcacao';
import Campo from '@/components/cadastros/campo';
import CampoDeSelecao from '@/components/cadastros/campo-de-selecao';
import { Input } from '@/components/ui/input';
import { nomesDeCategoria } from '@/lib/formato';
import { categoriasDeServico } from '@/schemas/cadastros/servico';
import type { ServicoData } from '@/types';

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
                    required
                    autoFocus
                />
            </Campo>

            <CampoDeSelecao
                id="categoria"
                rotulo="Categoria"
                erro={erros.categoria}
                opcoes={categoriasDeServico}
                nomes={nomesDeCategoria}
                valorInicial={servico?.categoria ?? 'comum'}
            />

            <div className="grid gap-6 sm:grid-cols-2">
                <Campo id="preco" rotulo="Preço (R$)" erro={erros.preco}>
                    <Input
                        id="preco"
                        name="preco"
                        type="number"
                        inputMode="decimal"
                        min={0}
                        step="0.01"
                        defaultValue={servico?.preco}
                        required
                    />
                </Campo>

                <Campo
                    id="duracao_min"
                    rotulo="Duração (minutos)"
                    erro={erros.duracao_min}
                >
                    <Input
                        id="duracao_min"
                        name="duracao_min"
                        type="number"
                        inputMode="numeric"
                        min={1}
                        step={1}
                        defaultValue={servico?.duracao_min}
                        required
                    />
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
