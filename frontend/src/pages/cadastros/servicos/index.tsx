import { Head, Link } from '@inertiajs/react';
import ServicoController from '@/actions/App/Http/Controllers/Cadastros/ServicoController';
import CabecalhoDaLista from '@/components/cadastros/cabecalho-da-lista';
import Situacao from '@/components/cadastros/situacao';
import {
    Cabecalho,
    Celula,
    Linha,
    Tabela,
    Vazia,
} from '@/components/cadastros/tabela';
import { formatarDinheiro, nomesDeCategoria } from '@/lib/formato';
import type { ServicoData } from '@/types';

export default function Servicos({
    servicos,
    podeGerenciar,
}: {
    servicos: ServicoData[];
    podeGerenciar: boolean;
}) {
    const colunas = ['Nome', 'Categoria', 'Preço', 'Duração', 'Situação'];

    if (podeGerenciar) {
        colunas.push('');
    }

    return (
        <>
            <Head title="Serviços" />

            <div className="flex flex-col gap-6 p-4">
                <CabecalhoDaLista
                    titulo="Serviços"
                    descricao="Catálogo com o preço de tabela e a duração de cada serviço."
                    novo={
                        podeGerenciar
                            ? {
                                  rotulo: 'Novo serviço',
                                  href: ServicoController.create(),
                              }
                            : null
                    }
                />

                <Tabela>
                    <Cabecalho colunas={colunas} />
                    <tbody>
                        {servicos.length === 0 && (
                            <Vazia
                                colunas={colunas.length}
                                texto="Nenhum serviço cadastrado."
                            />
                        )}
                        {servicos.map((servico) => (
                            <Linha key={servico.id} inativa={!servico.ativo}>
                                <Celula className="font-medium">
                                    {servico.nome}
                                </Celula>
                                <Celula>
                                    {nomesDeCategoria[servico.categoria]}
                                </Celula>
                                <Celula className="tabular-nums">
                                    {formatarDinheiro(servico.preco)}
                                </Celula>
                                <Celula className="tabular-nums">
                                    {servico.duracao_min} min
                                </Celula>
                                <Celula>
                                    <Situacao ativo={servico.ativo} />
                                </Celula>
                                {podeGerenciar && (
                                    <Celula className="text-right">
                                        <Link
                                            href={ServicoController.edit(
                                                servico.id,
                                            )}
                                            className="font-medium underline-offset-4 hover:underline"
                                        >
                                            Editar
                                        </Link>
                                    </Celula>
                                )}
                            </Linha>
                        ))}
                    </tbody>
                </Tabela>
            </div>
        </>
    );
}

Servicos.layout = {
    breadcrumbs: [{ title: 'Serviços', href: ServicoController.index() }],
};
