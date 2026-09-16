import { Form } from '@inertiajs/react';
import { Copy } from 'lucide-react';
import JornadaController from '@/actions/App/Http/Controllers/Cadastros/JornadaController';
import DiaDaJornada from '@/components/cadastros/dia-da-jornada';
import { Button } from '@/components/ui/button';
import { useJornada } from '@/hooks/use-jornada';
import type { DiaDeJornadaData } from '@/types';

/** Jornada semanal na edição do profissional; a agenda só abre vaga dentro dela. */
export default function JornadaDoProfissional({
    profissionalId,
    salva,
}: {
    profissionalId: string;
    salva: DiaDeJornadaData[];
}) {
    const { dias, alterar, marcarTrabalho, copiarPrimeiroDia } =
        useJornada(salva);

    return (
        <section className="flex flex-col gap-3 rounded-xl border p-4">
            <div className="flex flex-wrap items-start justify-between gap-2">
                <div>
                    <h3 className="font-semibold">🕐 Jornada</h3>
                    <p className="text-muted-foreground text-sm">
                        Horário de trabalho e almoço de cada dia. A agenda só
                        deixa marcar dentro dele.
                    </p>
                </div>
                <Button
                    type="button"
                    variant="outline"
                    size="sm"
                    onClick={copiarPrimeiroDia}
                    disabled={!dias[0]?.trabalha}
                >
                    <Copy />
                    Copiar segunda para os outros dias
                </Button>
            </div>

            <div className="text-muted-foreground hidden grid-cols-[6rem_repeat(4,minmax(0,1fr))] gap-2 border-b pb-2 text-xs sm:grid">
                <span>Dia</span>
                <span>Entrada</span>
                <span>Saída</span>
                <span>Almoço de</span>
                <span>Almoço até</span>
            </div>

            <Form
                {...JornadaController.update.form(profissionalId)}
                options={{ preserveScroll: true }}
                className="flex flex-col"
            >
                {({ processing, errors }) => (
                    <>
                        {dias.map((dia, i) => (
                            <DiaDaJornada
                                key={dia.diaSemana}
                                dia={dia}
                                indice={i}
                                erros={
                                    errors as Record<string, string | undefined>
                                }
                                aoMarcarTrabalho={(trabalha) =>
                                    marcarTrabalho(i, trabalha)
                                }
                                aoAlterar={(campo, valor) =>
                                    alterar(i, { [campo]: valor })
                                }
                            />
                        ))}
                        <div className="pt-3">
                            <Button disabled={processing}>
                                Salvar jornada
                            </Button>
                        </div>
                    </>
                )}
            </Form>
        </section>
    );
}
