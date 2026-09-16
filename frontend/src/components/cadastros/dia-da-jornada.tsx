import InputError from '@/components/input-error';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import type { CampoDeHora } from '@/hooks/use-jornada';
import type { DiaDeJornadaData } from '@/types';

const nomesDosDias = [
    'Domingo',
    'Segunda',
    'Terça',
    'Quarta',
    'Quinta',
    'Sexta',
    'Sábado',
];

const campos: { campo: CampoDeHora; nome: string; rotulo: string }[] = [
    { campo: 'inicio', nome: 'inicio', rotulo: 'Entrada' },
    { campo: 'fim', nome: 'fim', rotulo: 'Saída' },
    { campo: 'almocoInicio', nome: 'almoco_inicio', rotulo: 'Almoço de' },
    { campo: 'almocoFim', nome: 'almoco_fim', rotulo: 'Almoço até' },
];

/** Uma linha da jornada: trabalha ou folga, e os horários do dia. */
export default function DiaDaJornada({
    dia,
    indice,
    erros,
    aoMarcarTrabalho,
    aoAlterar,
}: {
    dia: DiaDeJornadaData;
    indice: number;
    erros: Record<string, string | undefined>;
    aoMarcarTrabalho: (trabalha: boolean) => void;
    aoAlterar: (campo: CampoDeHora, valor: string | null) => void;
}) {
    const nome = nomesDosDias[dia.diaSemana];
    const prefixo = `dias[${indice}]`;
    const erro = campos
        .map((c) => erros[`dias.${indice}.${c.nome}`])
        .find(Boolean);

    return (
        <div className="grid grid-cols-2 items-center gap-2 border-b py-3 last:border-0 sm:grid-cols-[6rem_repeat(4,minmax(0,1fr))]">
            <input
                type="hidden"
                name={`${prefixo}[dia_semana]`}
                value={dia.diaSemana}
            />
            {dia.trabalha && (
                <input type="hidden" name={`${prefixo}[trabalha]`} value="1" />
            )}

            <label className="col-span-2 flex items-center gap-2 text-sm font-medium sm:col-span-1">
                <Checkbox
                    checked={dia.trabalha}
                    onCheckedChange={(v) => aoMarcarTrabalho(v === true)}
                    aria-label={`${nome}: trabalha`}
                />
                {nome}
            </label>

            {dia.trabalha ? (
                campos.map(({ campo, nome: campoNome, rotulo }) => (
                    <label key={campo} className="grid gap-1">
                        <span className="text-muted-foreground text-xs sm:sr-only">
                            {rotulo}
                        </span>
                        <Input
                            type="time"
                            step={900}
                            name={`${prefixo}[${campoNome}]`}
                            value={dia[campo] ?? ''}
                            onChange={(e) =>
                                aoAlterar(campo, e.target.value || null)
                            }
                            aria-label={`${nome}: ${rotulo}`}
                            className="tabular-nums"
                        />
                    </label>
                ))
            ) : (
                <span className="text-muted-foreground col-span-2 text-sm sm:col-span-4">
                    Folga
                </span>
            )}

            {erro && (
                <div className="col-span-2 sm:col-span-4 sm:col-start-2">
                    <InputError message={erro} />
                </div>
            )}
        </div>
    );
}
