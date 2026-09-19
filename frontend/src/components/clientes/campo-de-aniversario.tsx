import { useState } from 'react';
import Campo from '@/components/cadastros/campo';
import { Input } from '@/components/ui/input';
import { mascararAniversario } from '@/lib/aniversario';

/** Aniversário opcional, com as barras postas enquanto se digita ("22/09" ou "22/09/1995"). */
export default function CampoDeAniversario({
    id,
    name,
    inicial,
    erro,
}: {
    id: string;
    name: string;
    inicial?: string | null;
    erro?: string;
}) {
    const [valor, setValor] = useState(inicial ?? '');

    return (
        <Campo
            id={id}
            rotulo="Aniversário (opcional)"
            dica="Dia e mês, como 22/09. O ano é opcional: 22/09/1995."
            erro={erro}
        >
            <Input
                id={id}
                name={name}
                value={valor}
                onChange={(e) => setValor(mascararAniversario(e.target.value))}
                inputMode="numeric"
                autoComplete="off"
                placeholder="22/09"
                className="h-11 md:h-9"
            />
        </Campo>
    );
}
