import { describe, expect, it } from 'vitest';
import { emojiDaBebida, emojiDoProduto } from '@/lib/emojis';

describe('emojiDaBebida', () => {
    it.each([
        ['Heineken', '🍺'],
        ['Cerveja Brahma', '🍺'],
        ['Guaraná', '🥤'],
        ['Fanta', '🥤'],
        ['Soda', '🥤'],
        ['Água com gás', '💧'],
        ['Água mineral', '💧'],
        ['Uva', '🧃'],
        ['Red Bull', '⚡'],
        ['Dose de whisky', '🥃'],
    ])('%s → %s', (nome, emoji) => {
        expect(emojiDaBebida(nome)).toBe(emoji);
    });

    it('usa o gelo quando não reconhece a bebida', () => {
        expect(emojiDaBebida('Kombucha')).toBe('🧊');
    });
});

describe('emojiDoProduto', () => {
    it('picks an emoji from the product name, with a bag as fallback', () => {
        expect(emojiDoProduto('Pomada grande')).toBe('🫙');
        expect(emojiDoProduto('Minoxidil')).toBe('💊');
        expect(emojiDoProduto('Óleo para barba')).toBe('🧴');
        expect(emojiDoProduto('Kit')).toBe('🎁');
        expect(emojiDoProduto('Boné')).toBe('🛍️');
    });
});
