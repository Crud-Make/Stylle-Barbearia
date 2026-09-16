import { Check, Copy } from 'lucide-react';
import { Spinner } from '@/components/ui/spinner';
import { useClipboard } from '@/hooks/use-clipboard';

/** Chave de configuração para digitar no autenticador, com botão de copiar. */
export default function ManualSetupKey({
    manualSetupKey,
}: {
    manualSetupKey: string | null;
}) {
    const [copiedText, copy] = useClipboard();
    const IconComponent = copiedText === manualSetupKey ? Check : Copy;

    return (
        <div className="flex w-full space-x-2">
            <div className="border-border flex w-full items-stretch overflow-hidden rounded-xl border">
                {!manualSetupKey ? (
                    <div className="bg-muted flex h-full w-full items-center justify-center p-3">
                        <Spinner />
                    </div>
                ) : (
                    <>
                        <input
                            type="text"
                            readOnly
                            value={manualSetupKey}
                            className="bg-background text-foreground h-full w-full p-3 outline-none"
                        />
                        <button
                            onClick={() => copy(manualSetupKey)}
                            className="border-border hover:bg-muted border-l px-3"
                        >
                            <IconComponent className="w-4" />
                        </button>
                    </>
                )}
            </div>
        </div>
    );
}
