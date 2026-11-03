import { Check, Copy } from 'lucide-react';
import { useState } from 'react';
import { Button } from '@/components/ui/button';

/** O copia-e-cola do Pix, selecionável, com o botão que copia para colar no app do banco. */
export default function CopiarCodigoPix({ codigo }: { codigo: string }) {
    const [copiado, setCopiado] = useState(false);

    const copiar = () => {
        navigator.clipboard
            .writeText(codigo)
            .then(() => {
                setCopiado(true);
                window.setTimeout(() => setCopiado(false), 2000);
            })
            .catch(() => undefined);
    };

    return (
        <div className="flex flex-col gap-3">
            <p className="bg-muted text-muted-foreground rounded-lg p-3 font-mono text-xs break-all select-all">
                {codigo}
            </p>
            <Button size="lg" className="h-12 text-base" onClick={copiar}>
                {copiado ? <Check aria-hidden /> : <Copy aria-hidden />}
                {copiado ? 'Código copiado' : 'Copiar código Pix'}
            </Button>
        </div>
    );
}
