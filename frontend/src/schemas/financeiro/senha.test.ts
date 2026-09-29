import { describe, expect, it } from 'vite-plus/test';
import { schemaErrors } from '@/lib/form-validation';
import {
    entrarNoFinanceiroSchema,
    senhaNovaDoFinanceiroSchema,
} from '@/schemas/financeiro/senha';

function errosDaSenhaNova(input: unknown): Record<string, string> {
    const resultado = senhaNovaDoFinanceiroSchema.safeParse(input);

    return resultado.success ? {} : schemaErrors(resultado.error);
}

describe('entrarNoFinanceiroSchema', () => {
    it('só cobra que a senha foi digitada', () => {
        expect(entrarNoFinanceiroSchema.safeParse({ senha: '1' }).success).toBe(
            true,
        );
        expect(
            schemaErrors(
                entrarNoFinanceiroSchema.safeParse({ senha: '' }).error!,
            ),
        ).toEqual({ senha: 'Digite a senha.' });
    });
});

describe('senhaNovaDoFinanceiroSchema', () => {
    it('aceita a senha que o Form Request aceita', () => {
        expect(
            errosDaSenhaNova({ senha: '1234', senha_confirmation: '1234' }),
        ).toEqual({});
    });

    it('cobra o tamanho e as duas senhas iguais com as mensagens do Laravel', () => {
        expect(errosDaSenhaNova({ senha: '', senha_confirmation: '' })).toEqual(
            { senha: 'Digite a senha.' },
        );
        expect(
            errosDaSenhaNova({ senha: '12', senha_confirmation: '12' }),
        ).toEqual({ senha: 'A senha precisa de pelo menos 4 caracteres.' });
        expect(
            errosDaSenhaNova({
                senha: '1'.repeat(101),
                senha_confirmation: '1'.repeat(101),
            }),
        ).toEqual({ senha: 'A senha pode ter no máximo 100 caracteres.' });
        expect(
            errosDaSenhaNova({ senha: '1234', senha_confirmation: '4321' }),
        ).toEqual({ senha: 'As duas senhas não são iguais.' });
    });
});
