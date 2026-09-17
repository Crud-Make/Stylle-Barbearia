import { paraData } from '@/lib/datas';
import type { ServicoParaMarcarData } from '@/types';

/** O barbeiro trabalha no dia (ISO) conforme os dias da semana da jornada (0 = domingo). */
export function trabalhaNoDia(iso: string, diasDaSemana: number[]): boolean {
    return diasDaSemana.includes(paraData(iso).getDay());
}

/** Soma de duração e preço dos serviços escolhidos. */
export function totalDosServicos(
    servicos: ServicoParaMarcarData[],
    escolhidos: string[],
): { duracaoMin: number; precoCentavos: number } {
    return servicos
        .filter((servico) => escolhidos.includes(servico.id))
        .reduce(
            (total, servico) => ({
                duracaoMin: total.duracaoMin + servico.duracaoMin,
                precoCentavos: total.precoCentavos + servico.precoCentavos,
            }),
            { duracaoMin: 0, precoCentavos: 0 },
        );
}

/** Máscara do WhatsApp enquanto digita: "61999998888" → "(61) 99999-8888". */
export function mascararWhatsapp(digitado: string): string {
    const d = digitado.replace(/\D/g, '').slice(0, 11);

    if (d.length <= 2) {
        return d.length === 0 ? '' : `(${d}`;
    }

    const meio = d.length === 11 ? 7 : 6;

    return d.length <= meio
        ? `(${d.slice(0, 2)}) ${d.slice(2)}`
        : `(${d.slice(0, 2)}) ${d.slice(2, meio)}-${d.slice(meio)}`;
}

/** Liga ou desliga um id numa lista, mantendo a ordem de escolha. */
export function alternarNaLista(lista: string[], id: string): string[] {
    return lista.includes(id)
        ? lista.filter((item) => item !== id)
        : [...lista, id];
}
