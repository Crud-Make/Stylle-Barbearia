import { z } from 'zod';

/** Dia na query string das telas por dia (?data=AAAA-MM-DD). */
export const dataIso = z.string().regex(/^\d{4}-\d{2}-\d{2}$/);
