import { X } from 'lucide-react';
import Campo from '@/components/cadastros/campo';
import CampoDeAniversario from '@/components/clientes/campo-de-aniversario';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';

export type ErrosDoClienteNovo = Partial<
    Record<'nome' | 'aniversario' | 'telefone', string>
>;

/** Cliente cadastrado junto com o horário: nome (vem da busca), aniversário (obrigatório) e WhatsApp. */
export default function ClienteNovo({
    nome,
    erros,
    aoDesistir,
}: {
    nome: string;
    erros: ErrosDoClienteNovo;
    aoDesistir: () => void;
}) {
    return (
        <div className="bg-muted/40 flex flex-col gap-3 rounded-md border p-3">
            <div className="flex items-center justify-between">
                <span className="text-sm font-medium">Cliente novo</span>
                <Button
                    type="button"
                    variant="ghost"
                    size="icon"
                    className="size-7"
                    aria-label="Voltar para a busca"
                    onClick={aoDesistir}
                >
                    <X />
                </Button>
            </div>
            <Campo id="cliente-novo-nome" rotulo="Nome" erro={erros.nome}>
                <Input
                    id="cliente-novo-nome"
                    name="cliente_novo[nome]"
                    defaultValue={nome}
                    autoComplete="off"
                    required
                    autoFocus
                />
            </Campo>
            <CampoDeAniversario
                id="cliente-novo-aniversario"
                name="cliente_novo[aniversario]"
                obrigatorio
                erro={erros.aniversario}
            />
            <Campo
                id="cliente-novo-telefone"
                rotulo="WhatsApp (opcional)"
                erro={erros.telefone}
            >
                <Input
                    id="cliente-novo-telefone"
                    name="cliente_novo[telefone]"
                    type="tel"
                    inputMode="tel"
                    autoComplete="off"
                    placeholder="(61) 99999-8888"
                />
            </Campo>
        </div>
    );
}
