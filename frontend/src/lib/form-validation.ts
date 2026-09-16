import type { z } from 'zod';

/**
 * Converte os problemas de um schema Zod no formato de erros do Inertia: uma mensagem por
 * campo, com o caminho em notação de ponto (`itens.0.nome`), igual às chaves que o Laravel
 * devolve. Assim os erros do cliente e os do servidor aparecem no mesmo lugar da tela.
 */
export function schemaErrors(error: z.ZodError): Record<string, string> {
    const errors: Record<string, string> = {};

    for (const issue of error.issues) {
        const field = issue.path.map(String).join('.');

        errors[field] ??= issue.message;
    }

    return errors;
}
