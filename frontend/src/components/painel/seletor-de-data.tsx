import { router } from '@inertiajs/react';
import { CalendarDays, ChevronLeft, ChevronRight } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { dashboard } from '@/routes';
import { dataDoPainel } from '@/schemas/painel';

/** Dia em ISO no fuso da barbearia (America/Sao_Paulo). */
function hojeIso(): string {
    return new Date().toLocaleDateString('en-CA', {
        timeZone: 'America/Sao_Paulo',
    });
}

function somarDias(iso: string, dias: number): string {
    const data = new Date(`${iso}T12:00:00Z`);
    data.setUTCDate(data.getUTCDate() + dias);

    return data.toISOString().slice(0, 10);
}

/** Navega um dia para trás ou para a frente; o dia vai na query string (?data=). */
export default function SeletorDeData({ data }: { data: string }) {
    const hoje = hojeIso();

    function abrir(iso: string) {
        if (!dataDoPainel.safeParse(iso).success) {
            return;
        }

        router.get(
            dashboard.url({ query: { data: iso } }),
            {},
            { preserveScroll: true, preserveState: true },
        );
    }

    return (
        <div className="flex items-center gap-2">
            <div className="inline-flex h-9 items-center overflow-hidden rounded-md border">
                <Button
                    variant="ghost"
                    size="icon"
                    className="size-9 rounded-none"
                    aria-label="Dia anterior"
                    onClick={() => abrir(somarDias(data, -1))}
                >
                    <ChevronLeft />
                </Button>
                <Button
                    variant="ghost"
                    className="h-9 rounded-none border-x px-3"
                    onClick={() => abrir(hoje)}
                    disabled={data === hoje}
                >
                    <CalendarDays />
                    Hoje
                </Button>
                <Button
                    variant="ghost"
                    size="icon"
                    className="size-9 rounded-none"
                    aria-label="Dia seguinte"
                    onClick={() => abrir(somarDias(data, 1))}
                    disabled={data >= hoje}
                >
                    <ChevronRight />
                </Button>
            </div>
        </div>
    );
}
