import { Checkbox } from '@/components/ui/checkbox';
import { Label } from '@/components/ui/label';

/**
 * Checkbox com rótulo de um formulário de cadastro. O id vira o name do campo; desmarcado, o
 * campo não é enviado e o servidor lê como false.
 */
export default function CaixaDeMarcacao({
    id,
    rotulo,
    marcadaInicialmente,
    marcada,
    aoMudar,
}: {
    id: string;
    rotulo: string;
    marcadaInicialmente?: boolean;
    marcada?: boolean;
    aoMudar?: (marcada: boolean) => void;
}) {
    return (
        <div className="flex items-center gap-3">
            <Checkbox
                id={id}
                name={id}
                defaultChecked={marcadaInicialmente}
                checked={marcada}
                onCheckedChange={
                    aoMudar === undefined
                        ? undefined
                        : (estado) => aoMudar(estado === true)
                }
            />
            <Label htmlFor={id}>{rotulo}</Label>
        </div>
    );
}
