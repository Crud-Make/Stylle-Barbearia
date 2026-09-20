import { describe, expect, it } from 'vite-plus/test';
import { schemaErrors } from '@/lib/form-validation';
import { metaSchema } from '@/schemas/painel/meta';

function errorsFor(input: unknown): Record<string, string> {
    const result = metaSchema.safeParse(input);

    return result.success ? {} : schemaErrors(result.error);
}

describe('metaSchema', () => {
    it('aceita a meta que o Form Request aceita', () => {
        expect(errorsFor({ atendimentos: '55', periodo: 'semanal' })).toEqual(
            {},
        );
        expect(errorsFor({ atendimentos: '300', periodo: 'mensal' })).toEqual(
            {},
        );
    });

    it('cobra o número de cortes com as mensagens do Laravel', () => {
        expect(errorsFor({ atendimentos: '', periodo: 'semanal' })).toEqual({
            atendimentos: 'O campo atendimentos é obrigatório.',
        });
        expect(errorsFor({ atendimentos: '12,5', periodo: 'semanal' })).toEqual(
            {
                atendimentos:
                    'O campo atendimentos deve ser um número inteiro.',
            },
        );
        expect(errorsFor({ atendimentos: '0', periodo: 'semanal' })).toEqual({
            atendimentos: 'O campo atendimentos deve ser pelo menos 1.',
        });
        expect(errorsFor({ atendimentos: '1000', periodo: 'semanal' })).toEqual(
            {
                atendimentos:
                    'O campo atendimentos não pode ser maior que 999.',
            },
        );
    });

    it('cobra um período dos dois que existem', () => {
        expect(errorsFor({ atendimentos: '30', periodo: '' })).toEqual({
            periodo: 'O campo período é obrigatório.',
        });
        expect(errorsFor({ atendimentos: '30', periodo: 'diario' })).toEqual({
            periodo: 'O valor selecionado para período é inválido.',
        });
    });
});
