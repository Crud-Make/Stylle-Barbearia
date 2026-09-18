import { Moon, Sun } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { useAppearance } from '@/hooks/use-appearance';

/** Lua e sol no topo: troca entre escuro e claro com um toque (fica salvo neste aparelho). */
export default function AlternarTema() {
    const { resolvedAppearance, updateAppearance } = useAppearance();
    const escuro = resolvedAppearance === 'dark';

    return (
        <Button
            variant="ghost"
            size="icon"
            onClick={() => updateAppearance(escuro ? 'light' : 'dark')}
            aria-label={escuro ? 'Usar tema claro' : 'Usar tema escuro'}
            title={escuro ? 'Tema claro' : 'Tema escuro'}
        >
            {escuro ? <Sun /> : <Moon />}
        </Button>
    );
}
