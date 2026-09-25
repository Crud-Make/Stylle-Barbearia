import { describe, expect, it } from 'vite-plus/test';
import { schemaErrors } from '@/lib/form-validation';
import { indicacaoSchema } from '@/schemas/indicacoes/indicacao';

function errorsFor(input: unknown): Record<string, string> {
    const result = indicacaoSchema.safeParse(input);

    return result.success ? {} : schemaErrors(result.error);
}

describe('indicacaoSchema', () => {
    it('aceita a indicação que o Form Request aceita', () => {
        expect(
            errorsFor({
                cliente_id: '0b7d7d1e-3f4c-4a55-9d0b-0f2a6e1c9a11',
                indicado_nome: 'Bruno',
            }),
        ).toEqual({});
    });

    it('cobra quem indicou e quem foi indicado com as mensagens do Laravel', () => {
        expect(errorsFor({ cliente_id: '', indicado_nome: '  ' })).toEqual({
            cliente_id: 'Escolha o cliente que indicou.',
            indicado_nome: 'Informe o nome de quem foi indicado.',
        });
        expect(
            errorsFor({ cliente_id: 'x', indicado_nome: 'a'.repeat(256) }),
        ).toEqual({
            indicado_nome:
                'O campo nome do indicado não pode ter mais de 255 caracteres.',
        });
    });
});
