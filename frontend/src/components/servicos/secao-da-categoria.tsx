import type { InertiaLinkProps } from '@inertiajs/react';
import CartaoDeServico from '@/components/servicos/cartao-de-servico';
import { Badge } from '@/components/ui/badge';
import type { GrupoDeServicos } from '@/hooks/use-catalogo-de-servicos';
import { emojiDaCategoria } from '@/lib/emojis';
import { nomesDeCategoria } from '@/lib/formato';
import type { CategoriaServico } from '@/types';

const descricoes: Record<CategoriaServico, string> = {
    comum: 'Cabelo, barba e acabamentos do dia a dia.',
    extra: 'Química, luzes e tratamentos.',
    combo: 'Pacotes de serviços feitos juntos.',
};

function textoDoVazio(grupo: GrupoDeServicos): string {
    const nome = nomesDeCategoria[grupo.categoria].toLowerCase();

    if (grupo.inativosEscondidos === 0) {
        return `Nenhum serviço ${nome} cadastrado.`;
    }

    return grupo.inativosEscondidos === 1
        ? `Nenhum serviço ${nome} ativo. Há 1 inativo escondido.`
        : `Nenhum serviço ${nome} ativo. Há ${grupo.inativosEscondidos} inativos escondidos.`;
}

/** Uma categoria do catálogo: título com contagem e a grade de cartões (ou o vazio dela). */
export default function SecaoDaCategoria({
    grupo,
    editarEm,
}: {
    grupo: GrupoDeServicos;
    editarEm: ((id: string) => NonNullable<InertiaLinkProps['href']>) | null;
}) {
    const titulo = `secao-${grupo.categoria}`;

    return (
        <section aria-labelledby={titulo} className="flex flex-col gap-4">
            <div className="flex flex-col gap-0.5">
                <div className="flex items-center gap-2">
                    <h3 id={titulo} className="text-lg font-semibold">
                        {emojiDaCategoria[grupo.categoria]}{' '}
                        {nomesDeCategoria[grupo.categoria]}
                    </h3>
                    <Badge variant="secondary" className="tabular-nums">
                        {grupo.servicos.length}
                    </Badge>
                </div>
                <p className="text-muted-foreground text-sm">
                    {descricoes[grupo.categoria]}
                </p>
            </div>

            {grupo.servicos.length === 0 ? (
                <p className="text-muted-foreground rounded-xl border border-dashed px-6 py-8 text-center text-sm">
                    {textoDoVazio(grupo)}
                </p>
            ) : (
                <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    {grupo.servicos.map((servico) => (
                        <CartaoDeServico
                            key={servico.id}
                            nome={servico.nome}
                            categoria={servico.categoria}
                            preco={servico.preco}
                            duracaoMin={servico.duracao_min}
                            ativo={servico.ativo}
                            editarEm={
                                editarEm === null ? null : editarEm(servico.id)
                            }
                        />
                    ))}
                </div>
            )}
        </section>
    );
}
