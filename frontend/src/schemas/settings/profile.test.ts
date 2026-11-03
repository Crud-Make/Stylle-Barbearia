import { describe, expect, it } from 'vite-plus/test';
import { schemaErrors } from '@/lib/form-validation';
import { profileUpdateSchema } from '@/schemas/settings/profile';

/** Erros que o schema produz para a entrada, no formato do Inertia. */
function errorsFor(input: unknown): Record<string, string> {
    const result = profileUpdateSchema.safeParse(input);

    return result.success ? {} : schemaErrors(result.error);
}

describe('profileUpdateSchema', () => {
    it('accepts a valid name and email', () => {
        expect(
            errorsFor({ name: 'Stally', email: 'contato@stallys.com.br' }),
        ).toEqual({});
    });

    it('requires name and email, ignoring surrounding whitespace', () => {
        expect(errorsFor({ name: '   ', email: '' })).toEqual({
            name: 'O campo nome é obrigatório.',
            email: 'O campo e-mail é obrigatório.',
        });
    });

    it('rejects values longer than 255 characters', () => {
        expect(
            errorsFor({
                name: 'a'.repeat(256),
                email: `${'a'.repeat(250)}@b.com`,
            }),
        ).toEqual({
            name: 'O campo nome não pode ter mais de 255 caracteres.',
            email: 'O campo e-mail não pode ter mais de 255 caracteres.',
        });
    });

    it('counts characters like mb_strlen, so 255 emojis still fit', () => {
        expect(errorsFor({ name: '💈'.repeat(255), email: 'a@b' })).toEqual({});
    });

    it('rejects an email without the at sign', () => {
        expect(errorsFor({ name: 'Stally', email: 'stallys.com.br' })).toEqual({
            email: 'O campo e-mail deve ser um endereço de e-mail válido.',
        });
    });

    it('accepts a blank username and mirrors the server rules for a filled one', () => {
        const base = { name: 'Luan', email: 'luan@b.com' };

        expect(errorsFor({ ...base, usuario: '' })).toEqual({});
        expect(errorsFor({ ...base, usuario: ' Luan.Barber ' })).toEqual({});
        expect(errorsFor({ ...base, usuario: 'lu' })).toEqual({
            usuario: 'O campo usuário deve ter pelo menos 3 caracteres.',
        });
        expect(errorsFor({ ...base, usuario: 'a'.repeat(31) })).toEqual({
            usuario: 'O campo usuário não pode ter mais de 30 caracteres.',
        });
        expect(errorsFor({ ...base, usuario: 'joão silva' })).toEqual({
            usuario:
                'Use só letras minúsculas, números, ponto ou sublinhado, sem espaço.',
        });
    });
});
