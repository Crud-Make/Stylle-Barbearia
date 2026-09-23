import type { ReactNode } from 'react';
import Campo from '@/components/cadastros/campo';
import CampoDeAniversario from '@/components/clientes/campo-de-aniversario';
import { Input } from '@/components/ui/input';
import { formatarTelefone } from '@/lib/formato';

export type ErrosRapidosDoCliente = Partial<
    Record<'nome' | 'aniversario' | 'telefone' | 'cidade', string>
>;

/**
 * Nome, aniversário, WhatsApp e cidade do cliente na agenda: no cliente novo (nomes "cliente_novo[...]")
 * e na correção rápida (nomes soltos). `inicial` preenche quem já existe. `aoMudarTelefone` avisa o
 * WhatsApp digitado e `avisoDoTelefone` aparece logo abaixo dele (ex.: "esse número já é do João").
 */
export default function CamposRapidosDoCliente({
    id,
    nomeDoCampo,
    inicial,
    obrigatorio,
    erros,
    aoMudarTelefone,
    avisoDoTelefone,
}: {
    id: string;
    nomeDoCampo: (
        campo: 'nome' | 'aniversario' | 'telefone' | 'cidade',
    ) => string;
    inicial: {
        nome: string;
        aniversario?: string | null;
        telefone?: string | null;
        cidade?: string | null;
    };
    obrigatorio: boolean;
    erros: ErrosRapidosDoCliente;
    aoMudarTelefone?: (telefone: string) => void;
    avisoDoTelefone?: ReactNode;
}) {
    return (
        <>
            <Campo id={`${id}-nome`} rotulo="Nome" erro={erros.nome}>
                <Input
                    id={`${id}-nome`}
                    name={nomeDoCampo('nome')}
                    defaultValue={inicial.nome}
                    autoComplete="off"
                    required
                    autoFocus
                />
            </Campo>
            <CampoDeAniversario
                id={`${id}-aniversario`}
                name={nomeDoCampo('aniversario')}
                inicial={inicial.aniversario}
                obrigatorio={obrigatorio}
                erro={erros.aniversario}
            />
            <Campo
                id={`${id}-telefone`}
                rotulo="WhatsApp (opcional)"
                erro={erros.telefone}
            >
                <Input
                    id={`${id}-telefone`}
                    name={nomeDoCampo('telefone')}
                    type="tel"
                    inputMode="tel"
                    autoComplete="off"
                    placeholder="(61) 99999-8888"
                    defaultValue={
                        inicial.telefone
                            ? formatarTelefone(inicial.telefone)
                            : ''
                    }
                    onChange={(e) => aoMudarTelefone?.(e.target.value)}
                />
            </Campo>
            {avisoDoTelefone}
            <Campo
                id={`${id}-cidade`}
                rotulo="Cidade (opcional)"
                erro={erros.cidade}
            >
                <Input
                    id={`${id}-cidade`}
                    name={nomeDoCampo('cidade')}
                    maxLength={100}
                    autoComplete="off"
                    defaultValue={inicial.cidade ?? ''}
                />
            </Campo>
        </>
    );
}
