import { Spinner } from '@/components/ui/spinner';
import { useAppearance } from '@/hooks/use-appearance';

/** QR code de configuração do autenticador, invertido no tema escuro. */
export default function QrCode({ qrCodeSvg }: { qrCodeSvg: string | null }) {
    const { resolvedAppearance } = useAppearance();

    return (
        <div className="mx-auto flex max-w-md overflow-hidden">
            <div className="border-border mx-auto aspect-square w-64 rounded-lg border">
                <div className="z-10 flex h-full w-full items-center justify-center p-5">
                    {qrCodeSvg ? (
                        <div
                            className="aspect-square w-full rounded-lg bg-white p-2 [&_svg]:size-full"
                            dangerouslySetInnerHTML={{
                                __html: qrCodeSvg,
                            }}
                            style={{
                                filter:
                                    resolvedAppearance === 'dark'
                                        ? 'invert(1) brightness(1.5)'
                                        : undefined,
                            }}
                        />
                    ) : (
                        <Spinner />
                    )}
                </div>
            </div>
        </div>
    );
}
