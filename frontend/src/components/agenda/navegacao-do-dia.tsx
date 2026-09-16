import { router } from '@inertiajs/react';
import { CalendarDays, ChevronLeft, ChevronRight } from 'lucide-react';
import AgendaController from '@/actions/App/Http/Controllers/Agenda/AgendaController';
import { Button } from '@/components/ui/button';
import { hojeIso } from '@/lib/agenda';
import { dataDaAgenda } from '@/schemas/agenda';

function somarDias(iso: string, dias: number): string {
    const data = new Date(`${iso}T12:00:00Z`);
    data.setUTCDate(data.getUTCDate() + dias);

    return data.toISOString().slice(0, 10);
}

/** Anda um dia para trás ou para a frente na agenda; o dia vai na query string (?data=). */
export default function NavegacaoDoDia({ data }: { data: string }) {
    const hoje = hojeIso();

    function abrir(iso: string) {
        if (!dataDaAgenda.safeParse(iso).success) {
            return;
        }

        router.get(
            AgendaController.index.url({ query: { data: iso } }),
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
            >
                <ChevronRight />
            </Button>
        </div>
    );
}
