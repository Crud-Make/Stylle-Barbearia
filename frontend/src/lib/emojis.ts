import type {
    CategoriaDespesa,
    CategoriaServico,
    FormaPagamento,
    Papel,
} from '@/types';

export const emojiDaForma: Record<FormaPagamento, string> = {
    pix: '⚡',
    dinheiro: '💵',
    cartao: '💳',
};

export const emojiDaCategoria: Record<CategoriaServico, string> = {
    comum: '✂️',
    extra: '✨',
    combo: '🎁',
};

export const emojiDaDespesa: Record<CategoriaDespesa, string> = {
    contas: '🧾',
    produtos: '🧴',
    vale: '🤝',
    outros: '📦',
};

export const emojiDoPapel: Record<Papel, string> = {
    dono: '👑',
    atendente: '📋',
    barbeiro: '💈',
};

/** Palavra no nome da bebida → emoji. A primeira que casar vence; a ordem importa ("água com gás" antes de "gás"). */
const emojisDeBebida: [RegExp, string][] = [
    [
        /cerveja|heineken|brahma|skol|budweiser|stella|corona|amstel|original|spaten|chopp/,
        '🍺',
    ],
    [/energ[eé]tic|red ?bull|monster/, '⚡'],
    [/[aá]gua/, '💧'],
    [/suco|del ?valle|uva|laranja/, '🧃'],
    [/whisk|vodka|dose|cacha[cç]a|gin/, '🥃'],
    [/vinho/, '🍷'],
    [/caf[eé]/, '☕'],
    [
        /refri|coca|guaran[aá]|fanta|soda|sprite|pepsi|kuat|schweppes|t[oô]nica/,
        '🥤',
    ],
];

/** Emoji de uma bebida pelo nome: "Heineken" → 🍺, "Guaraná" → 🥤; sem palavra conhecida, 🧊. */
export function emojiDaBebida(nome: string): string {
    const texto = nome.toLowerCase();

    return emojisDeBebida.find(([padrao]) => padrao.test(texto))?.[1] ?? '🧊';
}
