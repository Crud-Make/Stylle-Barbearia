import { describe, expect, it } from 'vite-plus/test';
import { z } from 'zod';
import { schemaErrors } from '@/lib/form-validation';

describe('schemaErrors', () => {
    it('keys nested fields with dots, like Laravel error keys', () => {
        const schema = z.object({
            itens: z.array(z.object({ nome: z.string().min(1, 'Vazio.') })),
        });
        const result = schema.safeParse({
            itens: [{ nome: 'ok' }, { nome: '' }],
        });

        expect(result.success).toBe(false);
        expect(result.success ? {} : schemaErrors(result.error)).toEqual({
            'itens.1.nome': 'Vazio.',
        });
    });

    it('keeps only the first message of a field', () => {
        const schema = z.object({
            nome: z.string().min(3, 'Primeira.').regex(/^\d+$/, 'Segunda.'),
        });
        const result = schema.safeParse({ nome: 'a' });

        expect(result.success ? {} : schemaErrors(result.error)).toEqual({
            nome: 'Primeira.',
        });
    });
});
