import Campo from '@/components/cadastros/campo';
import CampoDeAniversario from '@/components/clientes/campo-de-aniversario';
import { Input } from '@/components/ui/input';
import { formatarTelefone } from '@/lib/formato';
import type { ClienteData } from '@/types';

/** Nome, aniversário, telefone (com dica), cidade e observação do formulário de cliente. */
export default function CamposDoCliente({
    cliente,
    erros,
}: {
    cliente: ClienteData | null;
    erros: Partial<
        Record<
            'nome' | 'telefone' | 'aniversario' | 'cidade' | 'observacao',
            string
        >
    >;
}) {
    return (
        <>
            <Campo id="nome" rotulo="Nome" erro={erros.nome}>
                <Input
                    id="nome"
                    name="nome"
                    defaultValue={cliente?.nome}
                    autoComplete="off"
                    className="h-11 md:h-9"
                    required
                    autoFocus
                />
            </Campo>

            <CampoDeAniversario
                id="aniversario"
                name="aniversario"
                inicial={cliente?.aniversario}
                obrigatorio={cliente === null}
                erro={erros.aniversario}
            />

            <Campo
                id="telefone"
                rotulo="Telefone (opcional)"
                dica="Com DDD, do jeito que for mais fácil: (61) 99999-8888. Serve para chamar no WhatsApp e não pode ser o mesmo de outro cliente."
                erro={erros.telefone}
            >
                <Input
                    id="telefone"
                    name="telefone"
                    type="tel"
                    inputMode="tel"
                    autoComplete="off"
                    placeholder="(61) 99999-8888"
                    className="h-11 md:h-9"
                    defaultValue={
                        cliente?.telefone == null
                            ? ''
                            : formatarTelefone(cliente.telefone)
                    }
                />
            </Campo>

            <Campo id="cidade" rotulo="Cidade (opcional)" erro={erros.cidade}>
                <Input
                    id="cidade"
                    name="cidade"
                    maxLength={100}
                    defaultValue={cliente?.cidade ?? ''}
                    className="h-11 md:h-9"
                />
            </Campo>

            <Campo
                id="observacao"
                rotulo="Observação (opcional)"
                dica="Algo que ajude no próximo corte, como estilo preferido ou alergia."
                erro={erros.observacao}
            >
                <textarea
                    id="observacao"
                    name="observacao"
                    rows={3}
                    defaultValue={cliente?.observacao ?? ''}
                    className="border-input placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-ring/50 aria-invalid:border-destructive w-full rounded-md border bg-transparent px-3 py-2 text-base shadow-xs outline-none focus-visible:ring-[3px] md:text-sm"
                />
            </Campo>
        </>
    );
}
