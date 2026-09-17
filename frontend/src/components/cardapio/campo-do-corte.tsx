import { useState } from 'react';
import FotoDoEstilo from '@/components/cardapio/foto-do-estilo';
import InputError from '@/components/input-error';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import type { OpcaoDeCorteData } from '@/types';

const SEM_CORTE = 'sem-corte';

/**
 * Corte do cardápio (opcional) ao marcar horário ou lançar atendimento, com a foto de cada um.
 * Escolher avisa `aoEscolher` para o formulário marcar o serviço que o corte cobra.
 */
export default function CampoDoCorte({
    cortes,
    aoEscolher,
    erro,
}: {
    cortes: OpcaoDeCorteData[];
    aoEscolher?: (corte: OpcaoDeCorteData | null) => void;
    erro?: string;
}) {
    const [escolhido, setEscolhido] = useState(SEM_CORTE);

    if (cortes.length === 0) {
        return null;
    }

    function escolher(id: string) {
        setEscolhido(id);
        aoEscolher?.(cortes.find((c) => c.id === id) ?? null);
    }

    return (
        <div className="grid gap-2">
            <Label htmlFor="estilo_de_corte_id">
                Corte do cardápio (opcional)
            </Label>
            <Select value={escolhido} onValueChange={escolher}>
                <SelectTrigger id="estilo_de_corte_id" className="h-11 w-full">
                    <SelectValue />
                </SelectTrigger>
                <SelectContent>
                    <SelectItem value={SEM_CORTE}>
                        Sem corte do cardápio
                    </SelectItem>
                    {cortes.map((corte) => (
                        <SelectItem key={corte.id} value={corte.id}>
                            <FotoDoEstilo
                                nome={corte.nome}
                                fotoUrl={corte.fotoUrl}
                                className="size-7 rounded text-sm"
                            />
                            {corte.nome}
                        </SelectItem>
                    ))}
                </SelectContent>
            </Select>
            <input
                type="hidden"
                name="estilo_de_corte_id"
                value={escolhido === SEM_CORTE ? '' : escolhido}
            />
            <InputError message={erro} />
        </div>
    );
}
