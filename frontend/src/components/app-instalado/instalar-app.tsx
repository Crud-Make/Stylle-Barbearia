import { Share, Smartphone } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { useAppInstalado } from '@/hooks/use-app-instalado';

/**
 * Convite para pôr o app dos Barbeiros na tela do celular: botão no Android, passo a passo no
 * iPhone; some no computador e quando o app já está instalado.
 */
export default function InstalarApp() {
    const { instalado, podeInstalar, mostrarDicaDoIphone, instalar } =
        useAppInstalado();

    if (instalado) {
        return null;
    }

    if (podeInstalar) {
        return (
            <Button
                size="lg"
                className="w-full"
                onClick={() => void instalar()}
            >
                <Smartphone />
                Instalar no celular
            </Button>
        );
    }

    if (mostrarDicaDoIphone) {
        return (
            <p className="text-muted-foreground bg-card rounded-xl border p-4 text-center text-sm md:hidden">
                Para ter o app na tela do iPhone: toque em{' '}
                <Share className="inline size-4 align-text-bottom" />{' '}
                <strong>Compartilhar</strong> e depois em{' '}
                <strong>Adicionar à Tela de Início</strong>.
            </p>
        );
    }

    return null;
}
