import MeuPainelController from '@/actions/App/Http/Controllers/MeuPainel/MeuPainelController';
import FotoDoProfissional from '@/components/cadastros/foto-do-profissional';
import SeletorDeJanela from '@/components/meu/seletor-de-janela';
import SeletorDeDia from '@/components/seletor-de-dia';
import type { BarbeiroDoMeuPainelData, JanelaDoPainel } from '@/types';

/** Foto e nome do barbeiro, o período (dia, semana ou mês) e o dia escolhido. */
export default function CabecalhoDoMeuPainel({
    barbeiro,
    janela,
    data,
}: {
    barbeiro: BarbeiroDoMeuPainelData;
    janela: JanelaDoPainel;
    data: string;
}) {
    return (
        <div className="flex flex-col gap-4">
            <div className="flex items-center gap-3">
                <FotoDoProfissional
                    nome={barbeiro.nome}
                    fotoUrl={barbeiro.fotoUrl}
                    className="size-12"
                    classeDasIniciais="text-base font-semibold"
                />
                <div className="flex flex-col">
                    <span className="text-muted-foreground text-sm">
                        Meu painel
                    </span>
                    <h1 className="text-xl font-semibold tracking-tight">
                        {barbeiro.nome}
                    </h1>
                </div>
            </div>
            <div className="flex flex-wrap items-center gap-2">
                <SeletorDeJanela janela={janela} data={data} />
                <SeletorDeDia
                    data={data}
                    ateHoje
                    url={(iso) =>
                        MeuPainelController.index.url({
                            query: { janela, data: iso },
                        })
                    }
                />
            </div>
        </div>
    );
}
