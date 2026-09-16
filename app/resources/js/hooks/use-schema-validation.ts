import type {
    FormComponentRef,
    FormDataErrors,
    PendingVisit,
} from '@inertiajs/core';
import { useRef } from 'react';
import type { z } from 'zod';
import { schemaErrors } from '@/lib/form-validation';

/**
 * Validação no cliente para o `<Form>` do Inertia, a partir de um schema Zod.
 *
 * Espalhe o retorno no `<Form>`: o `onBefore` valida os dados antes da visita e, se houver
 * erro, cancela o envio e mostra as mensagens pelo mesmo `errors` que recebe os erros do
 * servidor. O Form Request continua sendo a fonte da verdade: o schema só poupa a ida ao
 * servidor em erro óbvio e nunca pode ser mais restritivo que as regras do Laravel.
 *
 * @example
 * const validation = useSchemaValidation(profileUpdateSchema);
 * <Form<ProfileUpdateForm> {...ProfileController.update.form()} {...validation}>
 */
export function useSchemaValidation<TSchema extends z.ZodObject>(
    schema: TSchema,
) {
    const ref = useRef<FormComponentRef<z.input<TSchema>>>(null);

    const onBefore = (visit: PendingVisit): boolean => {
        const data =
            visit.data instanceof FormData
                ? Object.fromEntries(visit.data)
                : visit.data;
        const result = schema.safeParse(data);

        if (result.success) {
            return true;
        }

        ref.current?.clearErrors();
        ref.current?.setError(
            schemaErrors(result.error) as FormDataErrors<z.input<TSchema>>,
        );

        return false;
    };

    return { ref, onBefore };
}
