import { Plus } from 'lucide-react';
import { Button } from '@/components/ui/button';

/** Botão do dono para cadastrar um corte novo no cardápio. */
export default function BotaoNovoCorte({ aoClicar }: { aoClicar: () => void }) {
    return (
        <Button onClick={aoClicar}>
            <Plus />
            Novo corte
        </Button>
    );
}
