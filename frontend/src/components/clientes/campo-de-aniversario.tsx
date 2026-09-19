import InputError from '@/components/input-error';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { useAniversario } from '@/hooks/use-aniversario';
import { diasDoMes, MESES } from '@/lib/aniversario';

/**
 * Aniversário em três partes: dia e mês na lista (só dias que o mês tem) e o ano, opcional,
 * digitado. Vai para o servidor num campo só, como "22/09" ou "22/09/1995".
 */
export default function CampoDeAniversario({
    id,
    name,
    inicial,
    obrigatorio,
    erro,
}: {
    id: string;
    name: string;
    inicial?: string | null;
    obrigatorio: boolean;
    erro?: string;
}) {
    const { partes, mudar, valor } = useAniversario(inicial);
    const dias = Array.from({ length: diasDoMes(partes.mes) }, (_, i) =>
        String(i + 1).padStart(2, '0'),
    );

    return (
        <div className="grid gap-2">
            <Label htmlFor={`${id}-dia`}>
                🎂 Aniversário{obrigatorio ? '' : ' (opcional)'}
            </Label>
            <input type="hidden" name={name} value={valor} />
            <div className="grid grid-cols-[5.5rem_1fr_5.5rem] gap-2">
                <Select
                    value={partes.dia}
                    onValueChange={(dia) => mudar({ dia })}
                >
                    <SelectTrigger
                        id={`${id}-dia`}
                        aria-label="Dia"
                        className="w-full"
                    >
                        <SelectValue placeholder="Dia" />
                    </SelectTrigger>
                    <SelectContent className="max-h-64">
                        {dias.map((dia) => (
                            <SelectItem key={dia} value={dia}>
                                {dia}
                            </SelectItem>
                        ))}
                    </SelectContent>
                </Select>
                <Select
                    value={partes.mes}
                    onValueChange={(mes) => mudar({ mes })}
                >
                    <SelectTrigger aria-label="Mês" className="w-full">
                        <SelectValue placeholder="Mês" />
                    </SelectTrigger>
                    <SelectContent className="max-h-64">
                        {MESES.map((mes) => (
                            <SelectItem key={mes.valor} value={mes.valor}>
                                {mes.nome}
                            </SelectItem>
                        ))}
                    </SelectContent>
                </Select>
                <Input
                    aria-label="Ano (opcional)"
                    value={partes.ano}
                    onChange={(e) =>
                        mudar({
                            ano: e.target.value.replace(/\D/g, '').slice(0, 4),
                        })
                    }
                    inputMode="numeric"
                    autoComplete="off"
                    placeholder="Ano"
                />
            </div>
            <p className="text-muted-foreground text-xs">
                Dia e mês{obrigatorio ? ' obrigatórios' : ''}. O ano é opcional.
            </p>
            <InputError message={erro} />
        </div>
    );
}
