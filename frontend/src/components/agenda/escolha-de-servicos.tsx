import { useState } from 'react';
import InputError from '@/components/input-error';
import { formatarDuracao } from '@/lib/agenda';
import { formatarCentavos } from '@/lib/formato';
import { cn } from '@/lib/utils';
import type { ServicoParaMarcarData } from '@/types';

/** Serviços do horário como botões marcáveis; a soma das durações diz quanto tempo ocupa. */
export default function EscolhaDeServicos({
    servicos,
    erro,
}: {
    servicos: ServicoParaMarcarData[];
    erro?: string;
}) {
    const [escolhidos, setEscolhidos] = useState<string[]>([]);
    const selecionados = servicos.filter((s) => escolhidos.includes(s.id));
    const duracao = selecionados.reduce((t, s) => t + s.duracaoMin, 0);
    const preco = selecionados.reduce((t, s) => t + s.precoCentavos, 0);

    function alternar(id: string, marcado: boolean) {
        setEscolhidos((atual) =>
            marcado ? [...atual, id] : atual.filter((e) => e !== id),
        );
    }

    return (
        <fieldset className="grid gap-2">
            <legend className="mb-2 flex w-full items-baseline justify-between text-sm font-medium">
                Serviços
                {selecionados.length > 0 && (
                    <span className="text-muted-foreground text-xs font-normal tabular-nums">
                        {formatarDuracao(duracao)} · {formatarCentavos(preco)}
                    </span>
                )}
            </legend>
            <div className="grid max-h-48 grid-cols-2 gap-1.5 overflow-y-auto pr-1">
                {servicos.map((servico) => {
                    const marcado = escolhidos.includes(servico.id);

                    return (
                        <label
                            key={servico.id}
                            className={cn(
                                'hover:bg-accent flex cursor-pointer items-center justify-between gap-2 rounded-md border px-2.5 py-2 text-sm transition-colors has-focus-visible:ring-2',
                                marcado && 'border-primary bg-primary/10',
                            )}
                        >
                            <input
                                type="checkbox"
                                name="servicos[]"
                                value={servico.id}
                                checked={marcado}
                                onChange={(e) =>
                                    alternar(servico.id, e.target.checked)
                                }
                                className="sr-only"
                            />
                            <span className="truncate">{servico.nome}</span>
                            <span className="text-muted-foreground shrink-0 text-xs">
                                {formatarDuracao(servico.duracaoMin)}
                            </span>
                        </label>
                    );
                })}
            </div>
            <InputError message={erro} />
        </fieldset>
    );
}
