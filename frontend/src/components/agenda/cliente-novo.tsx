import { X } from 'lucide-react';
import { useState } from 'react';
import CamposRapidosDoCliente from '@/components/clientes/campos-rapidos-do-cliente';
import type { ErrosRapidosDoCliente } from '@/components/clientes/campos-rapidos-do-cliente';
import TelefoneConhecido from '@/components/clientes/telefone-conhecido';
import { Button } from '@/components/ui/button';
import { clientePeloTelefone } from '@/lib/telefone';
import type { ClienteParaMarcarData } from '@/types';

export type ErrosDoClienteNovo = ErrosRapidosDoCliente;

/**
 * Cliente cadastrado junto com o horário: nome, aniversário e WhatsApp (os dois opcionais). O que
 * veio da busca preenche o nome ou, se foi um número, o WhatsApp. WhatsApp que já é de alguém
 * avisa e oferece usar esse cliente.
 */
export default function ClienteNovo({
    busca,
    clientes,
    erros,
    aoDesistir,
    aoUsar,
}: {
    busca: string;
    clientes: ClienteParaMarcarData[];
    erros: ErrosDoClienteNovo;
    aoDesistir: () => void;
    aoUsar: (cliente: ClienteParaMarcarData) => void;
}) {
    const buscouNumero = !/\p{L}/u.test(busca);
    const [telefone, setTelefone] = useState(buscouNumero ? busca : '');
    const conhecido = clientePeloTelefone(clientes, telefone);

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
                inicial={{
                    nome: buscouNumero ? '' : busca,
                    telefone: buscouNumero ? busca : null,
                }}
                obrigatorio={false}
                erros={erros}
                aoMudarTelefone={setTelefone}
                avisoDoTelefone={
                    conhecido && (
                        <TelefoneConhecido
                            cliente={conhecido}
                            aoUsar={() => aoUsar(conhecido)}
                        />
                    )
                }
            />
        </div>
    );
}
