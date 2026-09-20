import { z } from 'zod';
import { escolhaObrigatoria, numeroObrigatorio } from '@/schemas/regras';

export const periodosDaMeta = ['semanal', 'mensal'] as const;

/**
 * Espelho de App\Http\Requests\Painel\SalvarMetaRequest: a meta de cortes de um barbeiro ou da
 * barbearia. Quem pode salvar (só o dono) fica no servidor, na MetaPolicy.
 */
export const metaSchema = z.object({
    atendimentos: numeroObrigatorio('atendimentos', {
        inteiro: true,
        min: 1,
        max: 999,
    }),
    periodo: escolhaObrigatoria('período', periodosDaMeta),
});

export type MetaForm = z.input<typeof metaSchema>;
