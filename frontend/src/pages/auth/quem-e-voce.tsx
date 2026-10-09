import { Form, Head } from '@inertiajs/react';
import EntrarSemSenhaController from '@/actions/App/Http/Controllers/Acesso/EntrarSemSenhaController';
import FotoDoProfissional from '@/components/cadastros/foto-do-profissional';
import type { BarbeiroParaEntrarData } from '@/types/generated';

type Props = {
    barbeiros: BarbeiroParaEntrarData[];
};

/** App do barbeiro sem senha: toca no próprio nome e entra (o celular lembra depois). */
export default function QuemEVoce({ barbeiros }: Props) {
    return (
        <>
            <Head title="Quem é você?" />

            {barbeiros.length === 0 ? (
                <p className="text-muted-foreground text-center text-sm">
                    Nenhum barbeiro com acesso ainda. Peça ao Luan para liberar
                    o seu na Equipe.
                </p>
            ) : (
                <div className="grid grid-cols-2 gap-3">
                    {barbeiros.map((barbeiro) => (
                        <Form
                            key={barbeiro.id}
                            {...EntrarSemSenhaController.form(barbeiro.id)}
                        >
                            {({ processing }) => (
                                <button
                                    type="submit"
                                    disabled={processing}
                                    className="hover:bg-accent flex w-full flex-col items-center gap-2 rounded-xl border p-4 transition disabled:opacity-60"
                                >
                                    <FotoDoProfissional
                                        nome={barbeiro.nome}
                                        fotoUrl={barbeiro.fotoUrl}
                                        className="size-16"
                                        classeDasIniciais="text-lg"
                                    />
                                    <span className="text-sm font-medium">
                                        {barbeiro.nome}
                                    </span>
                                </button>
                            )}
                        </Form>
                    ))}
                </div>
            )}
        </>
    );
}

QuemEVoce.layout = {
    title: 'Quem é você?',
    description: 'Toque no seu nome para entrar',
};
