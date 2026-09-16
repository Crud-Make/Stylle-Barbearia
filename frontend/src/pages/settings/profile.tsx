import { Head, usePage } from '@inertiajs/react';
import DeleteUser from '@/components/delete-user';
import Heading from '@/components/heading';
import FormularioDePerfil from '@/components/settings/formulario-de-perfil';
import { edit } from '@/routes/profile';

export default function Profile({
    mustVerifyEmail,
    status,
}: {
    mustVerifyEmail: boolean;
    status?: string;
}) {
    const { auth } = usePage().props;

    // A rota exige login (middleware auth); sem usuário não há o que editar.
    if (auth.user === null) {
        return null;
    }

    return (
        <>
            <Head title="Configurações de perfil" />

            <h1 className="sr-only">Configurações de perfil</h1>

            <div className="space-y-6">
                <Heading
                    variant="small"
                    title="Perfil"
                    description="Atualize seu nome e seu e-mail"
                />

                <FormularioDePerfil
                    user={auth.user}
                    mustVerifyEmail={mustVerifyEmail}
                    status={status}
                />
            </div>

            <DeleteUser />
        </>
    );
}

Profile.layout = {
    breadcrumbs: [
        {
            title: 'Configurações de perfil',
            href: edit(),
        },
    ],
};
