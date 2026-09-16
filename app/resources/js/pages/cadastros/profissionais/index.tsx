import { Head, Link } from '@inertiajs/react';
import ProfissionalController from '@/actions/App/Http/Controllers/Cadastros/ProfissionalController';
import CabecalhoDaLista from '@/components/cadastros/cabecalho-da-lista';
import Situacao from '@/components/cadastros/situacao';
import {
    Cabecalho,
    Celula,
    Linha,
    Tabela,
    Vazia,
} from '@/components/cadastros/tabela';
import {
    formatarPercentual,
    nomesDePapel,
    nomesDePeriodo,
} from '@/lib/formato';
import type { ProfissionalData, RegraComissaoData } from '@/types';

/** "40%" para comissão fixa; "50%, 60% a partir de 30" para escalonada. */
function resumoDaComissao(comissao: RegraComissaoData): string {
    return comissao.faixas
        .map((faixa) =>
            faixa.a_partir_de === 0
                ? formatarPercentual(faixa.percentual)
                : `${formatarPercentual(faixa.percentual)} a partir de ${faixa.a_partir_de}`,
        )
        .join(', ');
}

export default function Profissionais({
    profissionais,
    podeGerenciar,
}: {
    profissionais: ProfissionalData[];
    podeGerenciar: boolean;
}) {
    const colunas = [
        'Nome',
        'Papel',
        'Atende',
        'Comissão de serviço',
        'Situação',
    ];

    if (podeGerenciar) {
        colunas.push('');
    }

    return (
        <>
            <Head title="Equipe" />

            <div className="flex flex-col gap-6 p-4">
                <CabecalhoDaLista
                    titulo="Equipe"
                    descricao="Dono, atendentes e barbeiros, com a regra de comissão de cada um."
                    novo={
                        podeGerenciar
                            ? {
                                  rotulo: 'Novo profissional',
                                  href: ProfissionalController.create(),
                              }
                            : null
                    }
                />

                <Tabela>
                    <Cabecalho colunas={colunas} />
                    <tbody>
                        {profissionais.length === 0 && (
                            <Vazia
                                colunas={colunas.length}
                                texto="Ninguém cadastrado na equipe."
                            />
                        )}
                        {profissionais.map((profissional) => (
                            <Linha
                                key={profissional.id}
                                inativa={!profissional.ativo}
                            >
                                <Celula className="font-medium">
                                    {profissional.nome}
                                </Celula>
                                <Celula className="whitespace-nowrap">
                                    {nomesDePapel[profissional.papel]}
                                    {profissional.nivel !== null &&
                                        ` · nível ${profissional.nivel}`}
                                </Celula>
                                <Celula>
                                    {profissional.faz_atendimento
                                        ? 'Sim'
                                        : 'Não'}
                                </Celula>
                                <Celula>
                                    {profissional.comissao === null ? (
                                        <span className="text-muted-foreground">
                                            Sem comissão
                                        </span>
                                    ) : (
                                        <>
                                            {resumoDaComissao(
                                                profissional.comissao,
                                            )}
                                            <span className="text-muted-foreground">
                                                {' '}
                                                (
                                                {nomesDePeriodo[
                                                    profissional.comissao
                                                        .periodo
                                                ].toLowerCase()}
                                                )
                                            </span>
                                        </>
                                    )}
                                </Celula>
                                <Celula>
                                    <Situacao ativo={profissional.ativo} />
                                </Celula>
                                {podeGerenciar && (
                                    <Celula className="text-right">
                                        <Link
                                            href={ProfissionalController.edit(
                                                profissional.id,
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

Profissionais.layout = {
    breadcrumbs: [{ title: 'Equipe', href: ProfissionalController.index() }],
};
