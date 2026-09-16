import { useState } from 'react';
import InputError from '@/components/input-error';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { paraHora, vagasLivres } from '@/lib/agenda';
import type { BarbeiroNaAgendaData, HorarioMarcadoData } from '@/types';

/** Barbeiro e horário lado a lado; a lista de horários só tem as vagas livres de quem foi escolhido. */
export default function BarbeiroEHorario({
    barbeiros,
    horarios,
    barbeiroInicial,
    horaInicial,
    erro,
}: {
    barbeiros: BarbeiroNaAgendaData[];
    horarios: HorarioMarcadoData[];
    barbeiroInicial: string;
    horaInicial: string | undefined;
    erro?: string;
}) {
    const [barbeiroId, setBarbeiroId] = useState(barbeiroInicial);
    const barbeiro = barbeiros.find((b) => b.id === barbeiroId);
    const vagas = barbeiro ? vagasLivres(barbeiro, horarios).map(paraHora) : [];
    const [hora, setHora] = useState(horaInicial ?? vagas[0] ?? '');

    function trocarBarbeiro(id: string) {
        const escolhido = barbeiros.find((b) => b.id === id);
        const livres = escolhido
            ? vagasLivres(escolhido, horarios).map(paraHora)
            : [];
        setBarbeiroId(id);
        setHora(livres.includes(hora) ? hora : (livres[0] ?? ''));
    }

    return (
        <div className="grid gap-2">
            <div className="grid grid-cols-[1fr_7rem] gap-3">
                <div className="grid gap-2">
                    <Label htmlFor="profissional_id">Barbeiro</Label>
                    <Select
                        name="profissional_id"
                        value={barbeiroId}
                        onValueChange={trocarBarbeiro}
                    >
                        <SelectTrigger id="profissional_id" className="w-full">
                            <SelectValue />
                        </SelectTrigger>
                        <SelectContent>
                            {barbeiros.map((b) => (
                                <SelectItem key={b.id} value={b.id}>
                                    {b.nome}
                                </SelectItem>
                            ))}
                        </SelectContent>
                    </Select>
                </div>
                <div className="grid gap-2">
                    <Label htmlFor="hora">Horário</Label>
                    <Select
                        name="hora"
                        value={hora}
                        onValueChange={setHora}
                        disabled={vagas.length === 0}
                    >
                        <SelectTrigger
                            id="hora"
                            className="w-full tabular-nums"
                        >
                            <SelectValue placeholder="Lotado" />
                        </SelectTrigger>
                        <SelectContent className="max-h-64">
                            {vagas.map((v) => (
                                <SelectItem
                                    key={v}
                                    value={v}
                                    className="tabular-nums"
                                >
                                    {v}
                                </SelectItem>
                            ))}
                        </SelectContent>
                    </Select>
                </div>
            </div>
            <InputError message={erro} />
        </div>
    );
}
