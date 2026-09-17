import { describe, expect, it } from 'vitest';
import { emojiDaBebida } from '@/lib/emojis';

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
