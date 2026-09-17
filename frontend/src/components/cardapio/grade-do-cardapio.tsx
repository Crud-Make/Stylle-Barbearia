import { router } from '@inertiajs/react';
import { Pencil } from 'lucide-react';
import EscolhaDeCorteController from '@/actions/App/Http/Controllers/Cardapio/EscolhaDeCorteController';
import CartaoDoEstilo from '@/components/cardapio/cartao-do-estilo';
import { Button } from '@/components/ui/button';
import type { EstiloDeCorteData, HorarioEscolhendoCorteData } from '@/types';

/**
 * Grade da vitrine. Escolhendo para um horário, o cartão inteiro é um botão que grava o corte; o
 * dono tem o lápis para editar. Sem nenhum dos dois, é só vitrine.
 */
export default function GradeDoCardapio({
    estilos,
    horario,
    aoEditar,
}: {
    estilos: EstiloDeCorteData[];
    horario: HorarioEscolhendoCorteData | null;
    aoEditar: ((estilo: EstiloDeCorteData) => void) | null;
}) {
    return (
        <div className="grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-3 xl:grid-cols-4">
            {estilos.map((estilo) =>
                horario === null ? (
                    <CartaoDoEstilo
                        key={estilo.id}
                        estilo={estilo}
                        acao={
                            aoEditar && (
                                <Button
                                    size="icon"
                                    variant="secondary"
                                    className="size-8 rounded-full"
                                    aria-label={`Editar ${estilo.nome}`}
                                    onClick={() => aoEditar(estilo)}
                                >
                                    <Pencil />
                                </Button>
                            )
                        }
                    />
                ) : (
                    <button
                        key={estilo.id}
                        type="button"
                        className="focus-visible:ring-ring/50 rounded-xl text-left focus-visible:ring-4 focus-visible:outline-none"
                        aria-label={`Escolher ${estilo.nome}`}
                        onClick={() =>
                            router.put(
                                EscolhaDeCorteController.update.url(horario.id),
                                {
                                    estilo_de_corte_id: estilo.id,
                                },
                            )
                        }
                    >
                        <CartaoDoEstilo
                            estilo={estilo}
                            escolhido={estilo.id === horario.estiloDeCorteId}
                        />
                    </button>
                ),
            )}
        </div>
    );
}
