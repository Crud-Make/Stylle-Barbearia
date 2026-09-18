/** Dinheiro que entra (atendimento, venda, caixinha, sobra no caixa). */
export const corDeEntrada = 'text-emerald-600 dark:text-emerald-400';

/** Dinheiro que sai ou falta (saída, vale, falta no fechamento). */
export const corDeSaida = 'text-red-600 dark:text-red-400';

/** Verde se positivo, vermelho se negativo, sem cor se zero. */
export function corDoSaldo(centavos: number): string | undefined {
    if (centavos === 0) {
        return undefined;
    }

    return centavos > 0 ? corDeEntrada : corDeSaida;
}

/** Cor de um barbeiro na agenda: faixa lateral e fundo do horário marcado, e a bolinha do cabeçalho. */
export type CorDoBarbeiro = { bloco: string; ponto: string };

const coresDosBarbeiros: CorDoBarbeiro[] = [
    { bloco: 'border-l-sky-500 bg-sky-500/15', ponto: 'bg-sky-500' },
    {
        bloco: 'border-l-emerald-500 bg-emerald-500/15',
        ponto: 'bg-emerald-500',
    },
    { bloco: 'border-l-violet-500 bg-violet-500/15', ponto: 'bg-violet-500' },
    { bloco: 'border-l-amber-500 bg-amber-500/15', ponto: 'bg-amber-500' },
    { bloco: 'border-l-rose-500 bg-rose-500/15', ponto: 'bg-rose-500' },
    { bloco: 'border-l-cyan-500 bg-cyan-500/15', ponto: 'bg-cyan-500' },
];

/** Pela posição do barbeiro na grade (a ordem da equipe); depois da sexta cor, as cores se repetem. */
export function corDoBarbeiro(posicao: number): CorDoBarbeiro {
    return coresDosBarbeiros[posicao % coresDosBarbeiros.length];
}
