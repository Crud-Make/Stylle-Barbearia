export type TemaDoPlano = {
    texto: string;
    fundo: string;
    borda: string;
    solido: string;
};

/** Cores de cada plano na aba Planos (fundo escuro): Master dourado, Premium roxo, VIP azul. */
export function temaDoPlano(nome: string): TemaDoPlano {
    const plano = nome.toLowerCase();

    if (plano.startsWith('plano premium')) {
        return {
            texto: 'text-[#A98BF0]',
            fundo: 'bg-[#A98BF0]/15',
            borda: 'border-[#A98BF0]',
            solido: 'bg-[#A98BF0]',
        };
    }

    if (plano.startsWith('plano vip')) {
        return {
            texto: 'text-[#6FA8F0]',
            fundo: 'bg-[#6FA8F0]/15',
            borda: 'border-[#6FA8F0]',
            solido: 'bg-[#6FA8F0]',
        };
    }

    return {
        texto: 'text-[#D4AF5A]',
        fundo: 'bg-[#D4AF5A]/15',
        borda: 'border-[#D4AF5A]',
        solido: 'bg-[#D4AF5A]',
    };
}

/** Quanto do prazo ainda resta, de 0 a 100 (a barrinha do cartão); sem validade, cheia. */
export function restanteDoPrazo(
    inicio: string,
    validoAte: string | null,
    diasRestantes: number | null,
): number {
    if (validoAte === null || diasRestantes === null) {
        return 100;
    }

    const total = Math.round(
        (Date.parse(validoAte) - Date.parse(inicio)) / 86_400_000,
    );

    return total <= 0
        ? 0
        : Math.max(0, Math.min(100, Math.round((diasRestantes / total) * 100)));
}

/** Cor dos dias restantes: verde com folga, laranja a 7 dias, vermelho a 3. */
export function corDoPrazo(diasRestantes: number | null): {
    texto: string;
    barra: string;
} {
    if (diasRestantes !== null && diasRestantes <= 3) {
        return { texto: 'text-[#F08A7A]', barra: 'bg-[#F08A7A]' };
    }

    return diasRestantes !== null && diasRestantes <= 7
        ? { texto: 'text-[#F0A86F]', barra: 'bg-[#F0A86F]' }
        : { texto: 'text-[#7FD1A0]', barra: 'bg-[#7FD1A0]' };
}
