import { X } from 'lucide-react';
import CamposRapidosDoCliente from '@/components/clientes/campos-rapidos-do-cliente';
import type { ErrosRapidosDoCliente } from '@/components/clientes/campos-rapidos-do-cliente';
import { Button } from '@/components/ui/button';

export type ErrosDoClienteNovo = ErrosRapidosDoCliente;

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
            <CamposRapidosDoCliente
                id="cliente-novo"
                nomeDoCampo={(campo) => `cliente_novo[${campo}]`}
                inicial={{ nome }}
                obrigatorio
                erros={erros}
            />
        </div>
    );
}
