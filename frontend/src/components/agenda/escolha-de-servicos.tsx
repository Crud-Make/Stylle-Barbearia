import { useState } from 'react';
import type { Dispatch, SetStateAction } from 'react';
import InputError from '@/components/input-error';
import { formatarDuracao } from '@/lib/busca';
import { formatarCentavos } from '@/lib/formato';
import { cn } from '@/lib/utils';
import type { ServicoParaMarcarData } from '@/types';

/** Serviços como etiquetas marcáveis: os comuns à vista, os extras ao pedir. A escolha fica no formulário. */
export default function EscolhaDeServicos({
    servicos,
    escolhidos,
    setEscolhidos,
    erro,
}: {
    servicos: ServicoParaMarcarData[];
    escolhidos: string[];
    setEscolhidos: Dispatch<SetStateAction<string[]>>;
    erro?: string;
}) {
    const [verExtras, setVerExtras] = useState(false);
    const selecionados = servicos.filter((s) => escolhidos.includes(s.id));
    const extras = servicos.filter((s) => s.categoria !== 'comum');
    const visiveis = verExtras
        ? servicos
        : servicos.filter(
              (s) => s.categoria === 'comum' || escolhidos.includes(s.id),
          );

    function alternar(id: string) {
        setEscolhidos((atual) =>
            atual.includes(id) ? atual.filter((e) => e !== id) : [...atual, id],
        );
    }

    return (
        <fieldset className="grid gap-2">
            <legend className="mb-2 flex w-full items-baseline justify-between text-sm font-medium">
                Serviços
                <span className="text-muted-foreground text-xs font-normal tabular-nums">
                    {selecionados.length > 0 &&
                        `${formatarDuracao(selecionados.reduce((t, s) => t + s.duracaoMin, 0))} · ${formatarCentavos(selecionados.reduce((t, s) => t + s.precoCentavos, 0))}`}
                </span>
            </legend>
            <div className="flex flex-wrap gap-1.5">
                {visiveis.map((servico) => (
                    <button
                        key={servico.id}
                        type="button"
                        aria-pressed={escolhidos.includes(servico.id)}
                        onClick={() => alternar(servico.id)}
                        className={cn(
                            'hover:bg-accent rounded-full border px-3 py-1 text-sm transition-colors',
                            escolhidos.includes(servico.id) &&
                                'border-primary bg-primary text-primary-foreground hover:bg-primary/90',
                        )}
                    >
                        {servico.nome}
                    </button>
                ))}
                {!verExtras && extras.length > 0 && (
                    <button
                        type="button"
                        onClick={() => setVerExtras(true)}
                        className="text-muted-foreground hover:text-foreground px-2 py-1 text-sm underline-offset-4 hover:underline"
                    >
                        + {extras.length} extras
                    </button>
                )}
            </div>
            {escolhidos.map((id) => (
                <input key={id} type="hidden" name="servicos[]" value={id} />
            ))}
            <InputError message={erro} />
        </fieldset>
    );
}
