import { describe, expect, it } from 'vite-plus/test';
import { schemaErrors } from '@/lib/form-validation';
import { servicoSchema } from '@/schemas/cadastros/servico';

function errorsFor(input: unknown): Record<string, string> {
    const result = servicoSchema.safeParse(input);

    return result.success ? {} : schemaErrors(result.error);
}

const valido = {
    nome: 'Luzes platinadas',
    categoria: 'extra',
    preco: '140.00',
    duracao_min: '120',
};

describe('servicoSchema', () => {
    it('accepts a valid service, with integer or two-decimal prices', () => {
        expect(errorsFor(valido)).toEqual({});
        expect(errorsFor({ ...valido, preco: '25.5' })).toEqual({});
        expect(errorsFor({ ...valido, preco: '0' })).toEqual({});
    });

    it('requires every field, with the server messages', () => {
        expect(
            errorsFor({ nome: ' ', categoria: '', preco: '', duracao_min: '' }),
        ).toEqual({
            nome: 'O campo nome é obrigatório.',
            categoria: 'O campo categoria é obrigatório.',
            preco: 'O campo preço é obrigatório.',
            duracao_min: 'O campo duração é obrigatório.',
        });
    });

    it('rejects out of range values like the server', () => {
        expect(
            errorsFor({
                nome: 'a'.repeat(256),
                categoria: 'kids',
                preco: '-1',
                duracao_min: '0',
            }),
        ).toEqual({
            nome: 'O campo nome não pode ter mais de 255 caracteres.',
            categoria: 'O valor selecionado para categoria é inválido.',
            preco: 'O campo preço deve ser pelo menos 0.',
            duracao_min: 'O campo duração deve ser pelo menos 1.',
        });
    });

    it('rejects wrong number formats like the server', () => {
        expect(
            errorsFor({ ...valido, preco: '30.555', duracao_min: '30.5' }),
        ).toEqual({
            preco: 'O campo preço deve ter no máximo 2 casas decimais.',
            duracao_min: 'O campo duração deve ser um número inteiro.',
        });
        expect(errorsFor({ ...valido, preco: 'trinta' })).toEqual({
            preco: 'O campo preço deve ser um número.',
        });
    });
});
