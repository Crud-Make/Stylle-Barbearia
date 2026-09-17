import { Link, router } from '@inertiajs/react';
import { ArrowLeft, X } from 'lucide-react';
import AgendaController from '@/actions/App/Http/Controllers/Agenda/AgendaController';
import EscolhaDeCorteController from '@/actions/App/Http/Controllers/Cardapio/EscolhaDeCorteController';
import { Button } from '@/components/ui/button';
import type { HorarioEscolhendoCorteData } from '@/types';

/** Faixa do modo escolha: de quem é o horário, voltar para a agenda e tirar a escolha. */
export default function FaixaDaEscolha({
    horario,
}: {
    horario: HorarioEscolhendoCorteData;
}) {
    return (
        <div className="bg-primary/10 border-primary/30 flex flex-wrap items-center justify-between gap-3 rounded-xl border px-4 py-3">
            <p className="text-sm">
                Escolha o corte de{' '}
                <strong>{horario.cliente ?? 'cliente sem cadastro'}</strong> ·{' '}
                {horario.hora} com {horario.barbeiro}
            </p>
            <div className="flex gap-2">
                {horario.estiloDeCorteId !== null && (
                    <Button
                        variant="ghost"
                        size="sm"
                        onClick={() =>
                            router.put(
                                EscolhaDeCorteController.update.url(horario.id),
                                { estilo_de_corte_id: null },
                            )
                        }
                    >
                        <X />
                        Tirar a escolha
                    </Button>
                )}
                <Button variant="outline" size="sm" asChild>
                    <Link
                        href={AgendaController.index.url({
                            query: { data: horario.data },
                        })}
                    >
                        <ArrowLeft />
                        Voltar para a agenda
                    </Link>
                </Button>
            </div>
        </div>
    );
}
