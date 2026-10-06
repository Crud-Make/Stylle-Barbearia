import { describe, expect, it } from 'vite-plus/test';
import { schemaErrors } from '@/lib/form-validation';
import { alterarFiadoSchema, lancarFiadoSchema } from '@/schemas/fiado/fiado';

function errorsFor(input: unknown, lancar = true): Record<string, string> {
    const result = (lancar ? lancarFiadoSchema : alterarFiadoSchema).safeParse(
        input,
    );

    return result.success ? {} : schemaErrors(result.error);
}

describe('fiado (inadimplentes)', () => {
    it('aceita o lançamento e a correção que o Form Request aceita', () => {
        const campos = { valor: '1.234,50', data: '2026-09-29', descricao: '' };

        expect(
            errorsFor({
                cliente_id: '0b7d7d1e-3f4c-4a55-9d0b-0f2a6e1c9a11',
                ...campos,
            }),
        ).toEqual({});
        expect(errorsFor(campos, false)).toEqual({});
    });

    it('cobra cliente, valor e data com as mensagens do Laravel', () => {
        expect(
            errorsFor({ cliente_id: '', valor: '', data: '', descricao: '' }),
        ).toEqual({
            cliente_id: 'Escolha o cliente que está devendo.',
            valor: 'Informe quanto o cliente deve.',
            data: 'Informe a data do débito.',
        });
        expect(
            errorsFor(
                {
                    valor: 'trinta',
                    data: '2026-09-29',
                    descricao: 'a'.repeat(256),
                },
                false,
            ),
        ).toEqual({
            valor: 'Informe o valor em reais, como 30,00.',
            descricao: 'O campo descrição não pode ter mais de 255 caracteres.',
        });
        expect(errorsFor({ valor: '0', data: '2026-09-29' }, false)).toEqual({
            valor: 'O valor precisa ser maior que zero.',
        });
    });
});
