import { Link } from '@inertiajs/react';
import BarbeiroController from '@/actions/App/Http/Controllers/Barbeiros/BarbeiroController';
import ProfissionalController from '@/actions/App/Http/Controllers/Cadastros/ProfissionalController';
import FotoDoProfissional from '@/components/cadastros/foto-do-profissional';
import LinkDeEditar from '@/components/cadastros/link-de-editar';
import Situacao from '@/components/cadastros/situacao';
import { Celula, Linha } from '@/components/cadastros/tabela';
import { periodoDaComissao, resumoDaComissao } from '@/lib/comissao';
import { emojiDoPapel } from '@/lib/emojis';
import { nomesDePapel } from '@/lib/formato';
import type { ProfissionalData } from '@/types';

/** Um integrante da equipe na lista, com foto, papel, nível e regra de comissão; o nome abre a tela dele. */
export default function LinhaDeProfissional({
    profissional,
    podeGerenciar,
}: {
    profissional: ProfissionalData;
    podeGerenciar: boolean;
}) {
    const { comissao } = profissional;

    return (
        <Linha inativa={!profissional.ativo}>
            <Celula className="font-medium">
                <Link
                    href={BarbeiroController.show(profissional.id)}
                    className="flex items-center gap-3 hover:underline"
                >
                    <FotoDoProfissional
                        nome={profissional.nome}
                        fotoUrl={profissional.foto_url}
                        className="size-9"
                        classeDasIniciais="text-xs font-semibold"
                    />
                    {profissional.nome}
                </Link>
            </Celula>
            <Celula className="whitespace-nowrap">
                {emojiDoPapel[profissional.papel]}{' '}
                {nomesDePapel[profissional.papel]}
                {profissional.nivel !== null &&
                    ` · nível ${profissional.nivel}`}
            </Celula>
            <Celula>{profissional.faz_atendimento ? 'Sim' : 'Não'}</Celula>
            <Celula>
                {comissao === null ? (
                    <span className="text-muted-foreground">Sem comissão</span>
                ) : (
                    <>
                        {resumoDaComissao(comissao)}
                        <span className="text-muted-foreground">
                            {' '}
                            ({periodoDaComissao(comissao)})
                        </span>
                    </>
                )}
            </Celula>
            {podeGerenciar && (
                <Celula className="text-sm">
                    {profissional.acesso ?? (
                        <span className="text-muted-foreground">sem conta</span>
                    )}
                </Celula>
            )}
            <Celula>
                <Situacao ativo={profissional.ativo} />
            </Celula>
            {podeGerenciar && (
                <LinkDeEditar
                    href={ProfissionalController.edit(profissional.id)}
                />
            )}
        </Linha>
    );
}
