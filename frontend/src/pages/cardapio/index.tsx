import { Head } from '@inertiajs/react';
import { useState } from 'react';
import CardapioController from '@/actions/App/Http/Controllers/Cardapio/CardapioController';
import BotaoNovoCorte from '@/components/cardapio/botao-novo-corte';
import DialogoDoEstilo from '@/components/cardapio/dialogo-do-estilo';
import type { EdicaoDeEstilo } from '@/components/cardapio/dialogo-do-estilo';
import FaixaDaEscolha from '@/components/cardapio/faixa-da-escolha';
import FiltroDoCardapio from '@/components/cardapio/filtro-do-cardapio';
import GradeDoCardapio from '@/components/cardapio/grade-do-cardapio';
import Heading from '@/components/heading';
import { useVitrineDoCardapio } from '@/hooks/use-vitrine-do-cardapio';
import type { CardapioData, HorarioEscolhendoCorteData } from '@/types';

/** Cardápio de cortes: vitrine para o cliente escolher no tablet; o dono cadastra e edita os cortes. */
export default function Cardapio({
    cardapio,
    podeGerenciar,
    horario,
}: {
    cardapio: CardapioData;
    podeGerenciar: boolean;
    horario: HorarioEscolhendoCorteData | null;
}) {
    const vitrine = useVitrineDoCardapio(cardapio.estilos);
    const [edicao, setEdicao] = useState<EdicaoDeEstilo>(null);

    return (
        <>
            <Head title="💈 Cardápio de cortes" />

            <div className="mx-auto flex w-full max-w-7xl flex-col gap-5 p-4 md:p-6">
                <div className="flex flex-wrap items-start justify-between gap-4 [&>header]:mb-0">
                    <Heading
                        title="💈 Cardápio de cortes"
                        description="Passe as fotos e escolha o seu estilo."
                    />
                    {podeGerenciar && (
                        <BotaoNovoCorte aoClicar={() => setEdicao('novo')} />
                    )}
                </div>

                {horario !== null && <FaixaDaEscolha horario={horario} />}

                {cardapio.estilos.length === 0 ? (
                    <p className="bg-card text-muted-foreground rounded-xl border p-10 text-center text-sm">
                        ✂️ Nenhum corte no cardápio ainda.
                        {podeGerenciar &&
                            ' Clique em "Novo corte" para começar.'}
                    </p>
                ) : (
                    <>
                        <FiltroDoCardapio
                            abas={vitrine.abas}
                            filtro={vitrine.filtro}
                            aoFiltrar={vitrine.setFiltro}
                        />
                        <GradeDoCardapio
                            estilos={vitrine.visiveis}
                            horario={horario}
                            aoEditar={podeGerenciar ? setEdicao : null}
                        />
                    </>
                )}
            </div>

            <DialogoDoEstilo
                edicao={edicao}
                servicos={cardapio.servicos}
                aoFechar={() => setEdicao(null)}
            />
        </>
    );
}

Cardapio.layout = {
    breadcrumbs: [{ title: 'Cardápio', href: CardapioController.index() }],
};
