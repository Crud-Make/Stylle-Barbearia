import { useEffect, useState } from 'react';
import { emAppInstalado } from '@/lib/app-instalado';

/** Evento que o Chrome do Android dispara quando o site pode ser instalado (fora dos tipos do DOM). */
type PedidoDeInstalacao = Event & { prompt: () => Promise<void> };

function ehIphone(): boolean {
    return /iphone|ipad|ipod/i.test(navigator.userAgent);
}

/**
 * PWA dos barbeiros: registra o service worker (public/sw.js) e guarda o pedido de instalação do
 * Android. No iPhone não há pedido: a tela mostra o caminho pelo Compartilhar.
 */
export function useAppInstalado() {
    const [pedido, setPedido] = useState<PedidoDeInstalacao | null>(null);
    const [instalado, setInstalado] = useState(emAppInstalado);

    useEffect(() => {
        if ('serviceWorker' in navigator) {
            void navigator.serviceWorker.register('/sw.js');
        }

        const guardar = (evento: Event) => {
            evento.preventDefault();
            setPedido(evento as PedidoDeInstalacao);
        };
        const marcarInstalado = () => setInstalado(true);

        window.addEventListener('beforeinstallprompt', guardar);
        window.addEventListener('appinstalled', marcarInstalado);

        return () => {
            window.removeEventListener('beforeinstallprompt', guardar);
            window.removeEventListener('appinstalled', marcarInstalado);
        };
    }, []);

    async function instalar() {
        await pedido?.prompt();
        setPedido(null);
    }

    return {
        instalado,
        podeInstalar: pedido !== null,
        mostrarDicaDoIphone: !instalado && ehIphone(),
        instalar,
    };
}
