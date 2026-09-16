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
