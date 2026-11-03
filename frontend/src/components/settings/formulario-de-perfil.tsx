import { Form } from '@inertiajs/react';
import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController';
import CampoDeUsuario from '@/components/auth/campo-de-usuario';
import InputError from '@/components/input-error';
import AvisoDeEmailNaoVerificado from '@/components/settings/aviso-de-email-nao-verificado';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useSchemaValidation } from '@/hooks/use-schema-validation';
import type { ProfileUpdateForm } from '@/schemas/settings/profile';
import { profileUpdateSchema } from '@/schemas/settings/profile';
import type { UserData } from '@/types';

type Props = {
    user: UserData;
    mustVerifyEmail: boolean;
    status?: string;
};

/** Formulário de nome, usuário e e-mail da conta, validado pelo schema que espelha o Form Request. */
export default function FormularioDePerfil({
    user,
    mustVerifyEmail,
    status,
}: Props) {
    const validation = useSchemaValidation(profileUpdateSchema);

    return (
        <Form<ProfileUpdateForm>
            {...ProfileController.update.form()}
            {...validation}
            noValidate
            options={{
                preserveScroll: true,
            }}
            className="space-y-6"
        >
            {({ processing, errors }) => (
                <>
                    <div className="grid gap-2">
                        <Label htmlFor="name">Nome</Label>

                        <Input
                            id="name"
                            className="mt-1 block w-full"
                            defaultValue={user.name}
                            name="name"
                            required
                            autoComplete="name"
                            placeholder="Nome completo"
                        />

                        <InputError className="mt-2" message={errors.name} />
                    </div>

                    <CampoDeUsuario
                        defaultValue={user.usuario}
                        error={errors.usuario}
                    />

                    <div className="grid gap-2">
                        <Label htmlFor="email">E-mail</Label>

                        <Input
                            id="email"
                            type="email"
                            className="mt-1 block w-full"
                            defaultValue={user.email}
                            name="email"
                            required
                            autoComplete="email"
                            placeholder="E-mail"
                        />

                        <InputError className="mt-2" message={errors.email} />
                    </div>

                    {mustVerifyEmail && user.email_verified_at === null && (
                        <AvisoDeEmailNaoVerificado status={status} />
                    )}

                    <div className="flex items-center gap-4">
                        <Button
                            disabled={processing}
                            data-test="update-profile-button"
                        >
                            Salvar
                        </Button>
                    </div>
                </>
            )}
        </Form>
    );
}
