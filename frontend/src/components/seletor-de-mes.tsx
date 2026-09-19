import { router } from '@inertiajs/react';
import { ChevronLeft, ChevronRight } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { formatarMes, hojeIso, somarMeses } from '@/lib/datas';

/** Anda um mês para trás ou para a frente, até o mês de hoje. O mês vai na query string (?mes=AAAA-MM). */
export default function SeletorDeMes({
    mes,
    url,
}: {
    mes: string;
    url: (mes: string) => string;
}) {
    const atual = hojeIso().slice(0, 7);

    function abrir(outro: string) {
        router.get(
            url(outro),
            {},
            { preserveScroll: true, preserveState: true },
        );
    }

    return (
        <div className="inline-flex h-9 items-center overflow-hidden rounded-md border">
            <Button
                variant="ghost"
                size="icon"
                className="size-9 rounded-none"
                aria-label="Mês anterior"
                onClick={() => abrir(somarMeses(mes, -1))}
            >
                <ChevronLeft />
            </Button>
            <span className="min-w-40 border-x px-3 text-center text-sm font-medium">
                {formatarMes(mes)}
            </span>
            <Button
                variant="ghost"
                size="icon"
                className="size-9 rounded-none"
                aria-label="Mês seguinte"
                onClick={() => abrir(somarMeses(mes, 1))}
                disabled={mes >= atual}
            >
                <ChevronRight />
            </Button>
        </div>
    );
}
