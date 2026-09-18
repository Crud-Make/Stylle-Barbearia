import { describe, expect, it } from 'vite-plus/test';
import { percentualDoTexto, produtoSchema } from '@/schemas/loja/produto';

describe('produto da loja', () => {
    it('accepts prices and commissions as typed', () => {
        expect(
            produtoSchema.safeParse({
                nome: 'Minoxidil',
                preco: '80,00',
                comissao_percentual: '33,33',
            }).success,
        ).toBe(true);
        expect(
            produtoSchema.safeParse({
                nome: 'Kit',
                preco: '110',
                comissao_percentual: '',
            }).success,
        ).toBe(true);
        expect(percentualDoTexto('20%')).toBe(20);
        expect(percentualDoTexto('abc')).toBeNull();
    });

    it('mirrors the server messages', () => {
        const erro = produtoSchema.safeParse({
            nome: '',
            preco: 'abc',
            comissao_percentual: '150',
        });

        expect(erro.success).toBe(false);
        expect(erro.error?.issues.map((i) => i.message)).toEqual(
            expect.arrayContaining([
                'Informe o preço em reais, como 25,00.',
                'A comissão vai de 0 a 100%.',
            ]),
        );
    });
});
