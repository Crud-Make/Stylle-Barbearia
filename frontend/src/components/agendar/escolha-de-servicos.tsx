import { Check } from 'lucide-react';
import { useState } from 'react';
import Opcao from '@/components/agendar/opcao';
import { formatarCentavos, formatarDuracao } from '@/lib/formato';
import type { ServicoParaMarcarData } from '@/types';

/** Lista de serviços com duração e preço; os comuns à vista, os extras ao pedir. Escolhe-se mais de um. */
export default function EscolhaDeServicos({
    servicos,
    escolhidos,
    aoAlternar,
}: {
    servicos: ServicoParaMarcarData[];
    escolhidos: string[];
    aoAlternar: (id: string) => void;
}) {
    const [verTodos, setVerTodos] = useState(false);
    const escondidos = servicos.filter(
        (s) => s.categoria !== 'comum' && !escolhidos.includes(s.id),
    );
    const visiveis = verTodos
        ? servicos
        : servicos.filter((s) => !escondidos.includes(s));

    return (
        <ul className="flex flex-col gap-2">
            {visiveis.map((servico) => {
                const escolhido = escolhidos.includes(servico.id);

                return (
                    <li key={servico.id}>
                        <Opcao
                            escolhida={escolhido}
                            onClick={() => aoAlternar(servico.id)}
                            className="flex w-full items-center gap-3 px-4 py-3 text-left"
                        >
                            <span className="flex-1 font-medium">
                                {servico.nome}
                            </span>
                            <span className="text-sm tabular-nums opacity-70">
                                {formatarDuracao(servico.duracaoMin)}
                            </span>
                            <span className="w-20 text-right text-sm font-medium tabular-nums">
                                {formatarCentavos(servico.precoCentavos)}
                            </span>
                            <Check
                                aria-hidden
                                className={
                                    escolhido ? 'size-4' : 'size-4 opacity-0'
                                }
                            />
                        </Opcao>
                    </li>
                );
            })}
            {!verTodos && escondidos.length > 0 && (
                <li>
                    <button
                        type="button"
                        onClick={() => setVerTodos(true)}
                        className="text-muted-foreground hover:text-foreground w-full py-2 text-sm underline-offset-4 hover:underline"
                    >
                        Ver mais {escondidos.length} serviços
                    </button>
                </li>
            )}
        </ul>
    );
}
