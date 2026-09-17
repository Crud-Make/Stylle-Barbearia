import { router } from '@inertiajs/react';
import { CalendarDays, ChevronLeft, ChevronRight } from 'lucide-react';
import { useState } from 'react';
import { Button } from '@/components/ui/button';
import { Calendar } from '@/components/ui/calendar';
import {
    Popover,
    PopoverContent,
    PopoverTrigger,
} from '@/components/ui/popover';
import {
    formatarDiaCurto,
    hojeIso,
    paraData,
    paraIso,
    somarDias,
} from '@/lib/datas';
import { dataIso } from '@/schemas/data';

/**
 * Anda um dia para trás ou para a frente, pula para qualquer dia pelo calendário ou volta para hoje.
 * O dia vai na query string (?data=) da URL que a tela passa; `ateHoje` trava os dias futuros.
 */
export default function SeletorDeDia({
    data,
    url,
    ateHoje = false,
}: {
    data: string;
    url: (iso: string) => string;
    ateHoje?: boolean;
}) {
    const [aberto, setAberto] = useState(false);
    const hoje = hojeIso();

    function abrir(iso: string) {
        if (!dataIso.safeParse(iso).success || (ateHoje && iso > hoje)) {
            return;
        }

        setAberto(false);
        router.get(url(iso), {}, { preserveScroll: true, preserveState: true });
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
                <Popover open={aberto} onOpenChange={setAberto}>
                    <PopoverTrigger asChild>
                        <Button
                            variant="ghost"
                            className="h-9 min-w-32 rounded-none border-x px-3 tabular-nums"
                            aria-label="Escolher o dia no calendário"
                        >
                            <CalendarDays />
                            {formatarDiaCurto(data)}
                        </Button>
                    </PopoverTrigger>
                    <PopoverContent className="w-auto p-2" align="end">
                        <Calendar
                            mode="single"
                            required
                            selected={paraData(data)}
                            defaultMonth={paraData(data)}
                            onSelect={(dia) => abrir(paraIso(dia))}
                            disabled={
                                ateHoje ? { after: paraData(hoje) } : undefined
                            }
                        />
                    </PopoverContent>
                </Popover>
                <Button
                    variant="ghost"
                    size="icon"
                    className="size-9 rounded-none"
                    aria-label="Dia seguinte"
                    onClick={() => abrir(somarDias(data, 1))}
                    disabled={ateHoje && data >= hoje}
                >
                    <ChevronRight />
                </Button>
            </div>
            <Button
                variant="outline"
                onClick={() => abrir(hoje)}
                disabled={data === hoje}
            >
                Hoje
            </Button>
        </div>
    );
}
