import { UserPlus, UserSearch } from 'lucide-react';
import { ToggleGroup, ToggleGroupItem } from '@/components/ui/toggle-group';

/** As duas portas do cliente no horário, sempre à vista: achar um cadastrado ou cadastrar um novo. */
export default function TipoDeCliente({
    novo,
    aoMudar,
}: {
    novo: boolean;
    aoMudar: (novo: boolean) => void;
}) {
    return (
        <ToggleGroup
            type="single"
            variant="outline"
            value={novo ? 'novo' : 'cadastrado'}
            onValueChange={(valor) => {
                if (valor !== '') {
                    aoMudar(valor === 'novo');
                }
            }}
            aria-label="Tipo de cliente"
            className="grid w-full grid-cols-2"
        >
            <ToggleGroupItem value="cadastrado" className="h-10 gap-2">
                <UserSearch className="size-4" />
                Já é cliente
            </ToggleGroupItem>
            <ToggleGroupItem value="novo" className="h-10 gap-2">
                <UserPlus className="size-4" />
                Cliente novo
            </ToggleGroupItem>
        </ToggleGroup>
    );
}
