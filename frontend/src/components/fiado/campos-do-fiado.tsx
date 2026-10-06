import CampoDeReais from '@/components/caixa/campo-de-reais';
import Campo from '@/components/cadastros/campo';
import { Input } from '@/components/ui/input';
import { textoDeCentavos } from '@/lib/reais-digitados';

/** Valor, data e descrição do débito, iguais no lançar e no editar. */
export default function CamposDoFiado({
    erros,
    hoje,
    inicial,
}: {
    erros: Partial<Record<'valor' | 'data' | 'descricao', string>>;
    hoje: string;
    inicial?: { valorCentavos: number; data: string; descricao: string | null };
}) {
    return (
        <>
            <CampoDeReais
                id="valor"
                rotulo="Quanto deve"
                erro={erros.valor}
                valorInicial={
                    inicial ? textoDeCentavos(inicial.valorCentavos) : undefined
                }
                obrigatorio
            />
            <Campo id="data" rotulo="Desde quando" erro={erros.data}>
                <Input
                    id="data"
                    name="data"
                    type="date"
                    max={hoje}
                    defaultValue={inicial?.data ?? hoje}
                    className="h-11"
                />
            </Campo>
            <Campo
                id="descricao"
                rotulo="Descrição"
                dica="Opcional: o que ficou devendo."
                erro={erros.descricao}
            >
                <Input
                    id="descricao"
                    name="descricao"
                    autoComplete="off"
                    defaultValue={inicial?.descricao ?? ''}
                    placeholder="Ex.: corte e barba"
                />
            </Campo>
        </>
    );
}
