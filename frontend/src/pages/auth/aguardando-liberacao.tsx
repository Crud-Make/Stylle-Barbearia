import { Head, Link } from '@inertiajs/react';
import { Hourglass } from 'lucide-react';
import AguardandoLiberacaoController from '@/actions/App/Http/Controllers/Cadastros/AguardandoLiberacaoController';
import { Button } from '@/components/ui/button';
import { logout } from '@/routes';

type Props = {
    nome: string;
    email: string;
    desativado: boolean;
};

/** Quem criou conta e ainda não foi ligado a ninguém da equipe espera aqui o Luan liberar. */
export default function AguardandoLiberacao({
    nome,
    email,
    desativado,
}: Props) {
    const primeiroNome = nome.trim().split(' ')[0];

    return (
        <>
            <Head title="Aguardando liberação" />

            <div className="flex flex-col items-center gap-5 text-center">
                <span className="inline-flex items-center gap-1.5 rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800 dark:bg-amber-950 dark:text-amber-300">
                    <Hourglass className="size-3.5" />
                    {desativado ? 'Acesso desativado' : 'Aguardando liberação'}
                </span>

                <div className="space-y-2">
                    <h1 className="text-xl font-semibold">
                        {desativado
                            ? `Olá, ${primeiroNome}`
                            : `Conta criada, ${primeiroNome}!`}
                    </h1>
                    <p className="text-muted-foreground text-sm">
                        {desativado
                            ? 'Seu acesso à barbearia está desativado. Fale com o Luan se precisar voltar.'
                            : 'Falta só o Luan liberar seu acesso. Avise ele que você se cadastrou; assim que ele liberar, é só tocar no botão abaixo.'}
                    </p>
                </div>

                <dl className="bg-muted grid w-full gap-1 rounded-lg px-4 py-3 text-left text-sm">
                    <div>
                        <dt className="text-muted-foreground inline">Nome: </dt>
                        <dd className="inline">{nome}</dd>
                    </div>
                    <div>
                        <dt className="text-muted-foreground inline">
                            E-mail:{' '}
                        </dt>
                        <dd className="inline break-all">{email}</dd>
                    </div>
                </dl>

                <Button asChild className="w-full">
                    <Link href={AguardandoLiberacaoController()}>
                        Já fui liberado
                    </Link>
                </Button>
                <Button asChild variant="ghost">
                    <Link href={logout()} as="button">
                        Sair
                    </Link>
                </Button>
            </div>
        </>
    );
}
