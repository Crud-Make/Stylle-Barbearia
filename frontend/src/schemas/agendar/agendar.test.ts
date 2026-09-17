import { describe, expect, it } from 'vite-plus/test';
import { schemaErrors } from '@/lib/form-validation';
import { agendarSchema } from '@/schemas/agendar/agendar';

function errorsFor(input: unknown): Record<string, string> {
    const result = agendarSchema.safeParse(input);

    return result.success ? {} : schemaErrors(result.error);
}

describe('agendarSchema', () => {
    it('aceita nome e WhatsApp, deixando o formato do número para o servidor', () => {
        expect(errorsFor({ nome: 'Rikelme', telefone: '9999' })).toEqual({});
    });

    it('exige nome e WhatsApp com as mensagens do servidor', () => {
        expect(errorsFor({ nome: ' ', telefone: '' })).toEqual({
            nome: 'O campo nome é obrigatório.',
            telefone: 'O campo telefone é obrigatório.',
        });
        expect(errorsFor({ nome: 'R', telefone: '61' })).toEqual({
            nome: 'O campo nome deve ter pelo menos 2 caracteres.',
        });
        expect(errorsFor({ nome: 'a'.repeat(81), telefone: '61' })).toEqual({
            nome: 'O campo nome não pode ter mais de 80 caracteres.',
        });
    });
});
