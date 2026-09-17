import CaixaDeMarcacao from '@/components/cadastros/caixa-de-marcacao';
import Campo from '@/components/cadastros/campo';
import CampoDeSelecao from '@/components/cadastros/campo-de-selecao';
import CampoDaFotoDoEstilo from '@/components/cardapio/campo-da-foto-do-estilo';
import { Input } from '@/components/ui/input';
import { categoriasDeCorte, nomesDeCategoriaDeCorte } from '@/lib/cardapio';
import type { EstiloDeCorteData, OpcaoDeServicoDoCardapioData } from '@/types';

/** Dados de um corte do cardápio: nome, descrição, categoria, serviço cobrado, foto e vitrine. */
export default function CamposDoEstilo({
    estilo,
    servicos,
    erros,
}: {
    estilo: EstiloDeCorteData | null;
    servicos: OpcaoDeServicoDoCardapioData[];
    erros: Record<string, string | undefined>;
}) {
    return (
        <>
            <Campo id="nome" rotulo="Nome do corte" erro={erros.nome}>
                <Input
                    id="nome"
                    name="nome"
                    maxLength={80}
                    defaultValue={estilo?.nome}
                    placeholder="Ex.: Low fade com risquinho"
                    required
                    autoFocus
                />
            </Campo>
            <Campo
                id="descricao"
                rotulo="Descrição (opcional)"
                erro={erros.descricao}
            >
                <textarea
                    id="descricao"
                    name="descricao"
                    maxLength={300}
                    rows={2}
                    defaultValue={estilo?.descricao ?? ''}
                    placeholder="Como fica, para quem combina…"
                    className="border-input placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-ring/50 aria-invalid:border-destructive w-full rounded-md border bg-transparent px-3 py-2 text-base shadow-xs outline-none focus-visible:ring-[3px] md:text-sm"
                />
            </Campo>
            <div className="grid gap-4 sm:grid-cols-2">
                <CampoDeSelecao
                    id="categoria"
                    rotulo="Categoria"
                    erro={erros.categoria}
                    opcoes={categoriasDeCorte}
                    nomes={nomesDeCategoriaDeCorte}
                    valorInicial={estilo?.categoria ?? 'degrade'}
                />
                <CampoDeSelecao
                    id="servico_id"
                    rotulo="Serviço cobrado"
                    erro={erros.servico_id}
                    opcoes={servicos.map((s) => s.id)}
                    nomes={Object.fromEntries(
                        servicos.map((s) => [s.id, s.nome]),
                    )}
                    valorInicial={estilo?.servicoId ?? servicos[0]?.id ?? ''}
                />
            </div>
            <CampoDaFotoDoEstilo
                nome={estilo?.nome ?? 'Novo corte'}
                fotoAtual={estilo?.fotoUrl ?? null}
                erro={erros.foto}
            />
            <CaixaDeMarcacao
                id="ativo"
                rotulo="Aparece na vitrine"
                marcadaInicialmente={estilo?.ativo ?? true}
            />
        </>
    );
}
