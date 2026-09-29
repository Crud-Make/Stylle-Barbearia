import { Form } from '@inertiajs/react';
import { KeyRound } from 'lucide-react';
import { useState } from 'react';
import SenhaDoFinanceiroController from '@/actions/App/Http/Controllers/Financeiro/SenhaDoFinanceiroController';
import CamposDaSenha from '@/components/financeiro/campos-da-senha';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { useSchemaValidation } from '@/hooks/use-schema-validation';
import { senhaNovaDoFinanceiroSchema } from '@/schemas/financeiro/senha';

/** Botão "Trocar senha" do Financeiro: a senha nova, digitada duas vezes, num diálogo. */
export default function TrocarSenha() {
    const [aberto, setAberto] = useState(false);
    const validacao = useSchemaValidation(senhaNovaDoFinanceiroSchema);

    return (
        <Dialog open={aberto} onOpenChange={setAberto}>
            <DialogTrigger asChild>
                <Button variant="outline" size="sm">
                    <KeyRound />
                    Trocar senha
                </Button>
            </DialogTrigger>
            <DialogContent className="sm:max-w-sm">
                <Form
                    {...SenhaDoFinanceiroController.update.form()}
                    {...validacao}
                    noValidate
                    resetOnError
                    options={{ preserveScroll: true }}
                    onSuccess={() => setAberto(false)}
                    className="flex flex-col gap-4"
                >
                    {({ processing, errors }) => (
                        <>
                            <DialogHeader>
                                <DialogTitle>
                                    Trocar a senha do Financeiro
                                </DialogTitle>
                                <DialogDescription>
                                    A senha nova passa a valer na próxima vez
                                    que alguém entrar no Financeiro.
                                </DialogDescription>
                            </DialogHeader>
                            <CamposDaSenha
                                id="senha-nova-do-financeiro"
                                nova
                                erro={errors.senha}
                            />
                            <DialogFooter>
                                <DialogClose asChild>
                                    <Button type="button" variant="ghost">
                                        Voltar
                                    </Button>
                                </DialogClose>
                                <Button disabled={processing}>Salvar</Button>
                            </DialogFooter>
                        </>
                    )}
                </Form>
            </DialogContent>
        </Dialog>
    );
}
