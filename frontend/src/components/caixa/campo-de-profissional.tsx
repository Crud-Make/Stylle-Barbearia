import Campo from '@/components/cadastros/campo';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import type { ProfissionalDoValeData } from '@/types';

/** Quem recebeu o vale: escolha entre os integrantes ativos da equipe. */
export default function CampoDeProfissional({
    profissionais,
    erro,
}: {
    profissionais: ProfissionalDoValeData[];
    erro?: string;
}) {
    return (
        <Campo id="profissional_id" rotulo="Quem recebeu" erro={erro}>
            <Select name="profissional_id">
                <SelectTrigger id="profissional_id" className="w-full">
                    <SelectValue placeholder="Escolha o profissional" />
                </SelectTrigger>
                <SelectContent>
                    {profissionais.map((profissional) => (
                        <SelectItem
                            key={profissional.id}
                            value={profissional.id}
                        >
                            {profissional.nome}
                        </SelectItem>
                    ))}
                </SelectContent>
            </Select>
        </Campo>
    );
}
