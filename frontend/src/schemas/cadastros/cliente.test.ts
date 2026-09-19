import { describe, expect, it } from 'vite-plus/test';
import { schemaErrors } from '@/lib/form-validation';
import { clienteSchema, novoClienteSchema } from '@/schemas/cadastros/cliente';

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

describe('clienteSchema: aniversário', () => {
    it('aceita dia e mês, com ou sem ano, e em branco', () => {
        expect(errorsFor({ nome: 'Rafa', aniversario: '22/09' })).toEqual({});
        expect(errorsFor({ nome: 'Rafa', aniversario: '22/09/1995' })).toEqual(
            {},
        );
        expect(errorsFor({ nome: 'Rafa', aniversario: '' })).toEqual({});
    });

    it('recusa o formato errado com a mensagem do servidor e deixa a data para ele', () => {
        expect(errorsFor({ nome: 'Rafa', aniversario: '22' })).toEqual({
            aniversario: 'Informe o aniversário como 22/09 ou 22/09/1995.',
        });
        expect(errorsFor({ nome: 'Rafa', aniversario: '31/04' })).toEqual({});
    });
});

describe('novoClienteSchema', () => {
    it('exige o aniversário ao cadastrar, com a mensagem do servidor', () => {
        const erros = (input: unknown) => {
            const r = novoClienteSchema.safeParse(input);

            return r.success ? {} : schemaErrors(r.error);
        };

        expect(erros({ nome: 'Rafa' })).toEqual({
            aniversario: 'Informe o aniversário do cliente.',
        });
        expect(erros({ nome: 'Rafa', aniversario: '' })).toEqual({
            aniversario: 'Informe o aniversário do cliente.',
        });
        expect(erros({ nome: 'Rafa', aniversario: '22/09' })).toEqual({});
    });
});
