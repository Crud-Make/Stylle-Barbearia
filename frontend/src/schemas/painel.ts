import { z } from 'zod';

/** Query string do painel (?data=AAAA-MM-DD). Fora disso, o servidor cai em hoje. */
export const dataDoPainel = z.string().regex(/^\d{4}-\d{2}-\d{2}$/);
