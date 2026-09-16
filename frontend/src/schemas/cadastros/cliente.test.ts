import { describe, expect, it } from 'vite-plus/test';
import { schemaErrors } from '@/lib/form-validation';
import { clienteSchema } from '@/schemas/cadastros/cliente';

function errorsFor(input: unknown): Record<string, string> {
    const result = clienteSchema.safeParse(input);

    return result.success ? {} : schemaErrors(result.error);
}

describe('clienteSchema', () => {
    it('accepts a client with only the name', () => {
        expect(errorsFor({ nome: 'Rikelme' })).toEqual({});
    });

    it('leaves the phone to the server, whatever was typed', () => {
        expect(errorsFor({ nome: 'Rikelme', telefone: '9999-8888' })).toEqual(
            {},
        );
    });

    it('requires the name and limits the lengths like the server', () => {
        expect(errorsFor({ nome: '   ' })).toEqual({
            nome: 'O campo nome é obrigatório.',
        });
        expect(
            errorsFor({ nome: 'a'.repeat(256), observacao: 'a'.repeat(1001) }),
        ).toEqual({
            nome: 'O campo nome não pode ter mais de 255 caracteres.',
            observacao:
                'O campo observação não pode ter mais de 1000 caracteres.',
        });
    });
});
