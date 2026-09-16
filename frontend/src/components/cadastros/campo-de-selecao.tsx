import Campo from '@/components/cadastros/campo';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';

/** Campo de escolha entre valores fechados (enum), com rótulo legível para cada valor. */
export default function CampoDeSelecao<T extends string>({
    id,
    rotulo,
    dica,
    erro,
    opcoes,
    nomes,
    valorInicial,
    aoMudar,
}: {
    id: string;
    rotulo: string;
    dica?: string;
    erro?: string;
    opcoes: readonly T[];
    nomes: Record<T, string>;
    valorInicial: T;
    aoMudar?: (valor: T) => void;
}) {
    return (
        <Campo id={id} rotulo={rotulo} dica={dica} erro={erro}>
            <Select
                name={id}
                defaultValue={valorInicial}
                onValueChange={(valor) => aoMudar?.(valor as T)}
            >
                <SelectTrigger id={id} className="w-full">
                    <SelectValue />
                </SelectTrigger>
                <SelectContent>
                    {opcoes.map((opcao) => (
                        <SelectItem key={opcao} value={opcao}>
                            {nomes[opcao]}
                        </SelectItem>
                    ))}
                </SelectContent>
            </Select>
        </Campo>
    );
}
