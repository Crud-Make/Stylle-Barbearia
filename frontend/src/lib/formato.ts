import type {
    CategoriaDespesa,
    CategoriaServico,
    FormaPagamento,
    Papel,
    Periodo,
} from '@/types';

const reais = new Intl.NumberFormat('pt-BR', {
    style: 'currency',
    currency: 'BRL',
});

/** Valor decimal vindo do servidor ("30.00") em reais: "R$ 30,00". */
export function formatarDinheiro(valor: string): string {
    return reais.format(Number(valor));
}

/** Percentual decimal ("50.00") sem zeros à toa: "50%", "12,5%". */
export function formatarPercentual(valor: string): string {
    return `${Number(valor).toLocaleString('pt-BR', { maximumFractionDigits: 2 })}%`;
}

/**
 * Telefone em E.164 como se lê no Brasil: "+5561999998888" vira "(61) 99999-8888". Número de
 * fora do Brasil fica como está.
 */
export function formatarTelefone(telefone: string): string {
    const nacional = /^\+55(\d{2})(\d{4,5})(\d{4})$/.exec(telefone);

    return nacional === null
        ? telefone
        : `(${nacional[1]}) ${nacional[2]}-${nacional[3]}`;
}

export const nomesDeCategoria: Record<CategoriaServico, string> = {
    comum: 'Comum',
    extra: 'Extra',
    combo: 'Combo',
};

export const nomesDePapel: Record<Papel, string> = {
    dono: 'Dono',
    atendente: 'Atendente',
    barbeiro: 'Barbeiro',
};

export const nomesDePeriodo: Record<Periodo, string> = {
    semanal: 'Semanal',
    mensal: 'Mensal',
};

/** Centavos inteiros vindos do servidor (4500) em reais: "R$ 45,00". */
export function formatarCentavos(centavos: number): string {
    return reais.format(centavos / 100);
}

/** "2026-09-16" → "Quarta-feira, 16 de setembro de 2026". */
export function formatarDataPorExtenso(iso: string): string {
    const texto = new Date(`${iso}T12:00:00`).toLocaleDateString('pt-BR', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    });

    return texto.charAt(0).toUpperCase() + texto.slice(1);
}

export const nomesDeFormaPagamento: Record<FormaPagamento, string> = {
    pix: 'Pix',
    dinheiro: 'Dinheiro',
    cartao: 'Cartão',
    fiado: 'Inadimplente',
};

/** Formas em que o dinheiro entra na hora: tudo menos o fiado, que só existe no lançamento do atendimento. */
export const formasQueEntramNoCaixa = [
    'pix',
    'dinheiro',
    'cartao',
] as const satisfies readonly FormaPagamento[];

export const nomesDeCategoriaDespesa: Record<CategoriaDespesa, string> = {
    contas: 'Contas',
    produtos: 'Produtos',
    vale: 'Vale',
    outros: 'Outros',
};

/** Duração em minutos como se fala: 30 → "30 min", 90 → "1h30", 120 → "2h". */
export function formatarDuracao(minutos: number): string {
    if (minutos < 60) {
        return `${minutos} min`;
    }

    const resto = minutos % 60;

    return `${Math.floor(minutos / 60)}h${resto === 0 ? '' : String(resto).padStart(2, '0')}`;
}

/** "2026-09-10" → "10/09/2026". */
export function formatarData(iso: string): string {
    const [ano, mes, dia] = iso.split('-');

    return `${dia}/${mes}/${ano}`;
}

/** Conversa de WhatsApp com um telefone em E.164: "+5561999998888" → "https://wa.me/5561999998888". */
export function linkDoWhatsApp(telefone: string): string {
    return `https://wa.me/${telefone.replace(/\D/g, '')}`;
}
