import { Head } from '@inertiajs/react';
import ServicoController from '@/actions/App/Http/Controllers/Cadastros/ServicoController';
import CabecalhoDaLista from '@/components/cadastros/cabecalho-da-lista';
import CatalogoVazio from '@/components/servicos/catalogo-vazio';
import FiltroDoCatalogo from '@/components/servicos/filtro-do-catalogo';
import IndicadoresDoCatalogo from '@/components/servicos/indicadores-do-catalogo';
import SecaoDaCategoria from '@/components/servicos/secao-da-categoria';
import { useCatalogoDeServicos } from '@/hooks/use-catalogo-de-servicos';
import type { ServicoData } from '@/types';

/** Catálogo de serviços agrupado por categoria, com filtro no cliente. */
export default function Servicos({
    servicos,
    podeGerenciar,
}: {
    servicos: ServicoData[];
    podeGerenciar: boolean;
}) {
    const catalogo = useCatalogoDeServicos(servicos);

    return (
        <>
            <Head title="Serviços" />

            <div className="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
                <CabecalhoDaLista
                    titulo="✂️ Serviços"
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

                {servicos.length === 0 ? (
                    <CatalogoVazio
                        novoEm={
                            podeGerenciar ? ServicoController.create() : null
                        }
                    />
                ) : (
                    <>
                        <IndicadoresDoCatalogo resumo={catalogo.resumo} />
                        <FiltroDoCatalogo
                            categoria={catalogo.categoria}
                            aoEscolherCategoria={catalogo.setCategoria}
                            contagem={catalogo.contagemPorCategoria}
                            mostrarInativos={catalogo.mostrarInativos}
                            aoMostrarInativos={catalogo.setMostrarInativos}
                            inativos={catalogo.inativos}
                        />
                        <div className="flex flex-col gap-10">
                            {catalogo.grupos.map((grupo) => (
                                <SecaoDaCategoria
                                    key={grupo.categoria}
                                    grupo={grupo}
                                    editarEm={
                                        podeGerenciar
                                            ? (id) => ServicoController.edit(id)
                                            : null
                                    }
                                />
                            ))}
                        </div>
                    </>
                )}
            </div>
        </>
    );
}

Servicos.layout = {
    breadcrumbs: [{ title: 'Serviços', href: ServicoController.index() }],
};
