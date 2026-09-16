import { z } from 'zod';

/** Query string da agenda (?data=AAAA-MM-DD). Fora disso, o servidor recusa. */
export const dataDaAgenda = z.string().regex(/^\d{4}-\d{2}-\d{2}$/);
