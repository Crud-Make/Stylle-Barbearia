import Campo from '@/components/cadastros/campo';
import CampoDeAniversario from '@/components/clientes/campo-de-aniversario';
import { Input } from '@/components/ui/input';
import { formatarTelefone } from '@/lib/formato';

export type ErrosRapidosDoCliente = Partial<
    Record<'nome' | 'aniversario' | 'telefone', string>
>;

/**
 * Nome, aniversário e WhatsApp do cliente na agenda: no cliente novo (nomes "cliente_novo[...]")
 * e na correção rápida (nomes soltos). `inicial` preenche quem já existe.
 */
export default function CamposRapidosDoCliente({
    id,
    nomeDoCampo,
    inicial,
    obrigatorio,
    erros,
}: {
    id: string;
    nomeDoCampo: (campo: 'nome' | 'aniversario' | 'telefone') => string;
    inicial: {
        nome: string;
        aniversario?: string | null;
        telefone?: string | null;
    };
    obrigatorio: boolean;
    erros: ErrosRapidosDoCliente;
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
                />
            </Campo>
        </>
    );
}
