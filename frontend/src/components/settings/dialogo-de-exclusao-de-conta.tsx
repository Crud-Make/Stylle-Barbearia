import { Form } from '@inertiajs/react';
import { useRef } from 'react';
import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController';
import InputError from '@/components/input-error';
import PasswordInput from '@/components/password-input';
import { Button } from '@/components/ui/button';
import {
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogTitle,
} from '@/components/ui/dialog';
import { Label } from '@/components/ui/label';

/** Conteúdo do diálogo que confirma, com a senha, a exclusão definitiva da conta. */
export default function DialogoDeExclusaoDeConta() {
    const passwordInput = useRef<HTMLInputElement>(null);

    return (
        <DialogContent>
            <DialogTitle>
                Tem certeza de que quer excluir sua conta?
            </DialogTitle>
            <DialogDescription>
                Depois de excluída, a conta e todos os dados dela são apagados
                para sempre. Digite sua senha para confirmar que quer excluir a
                conta definitivamente.
            </DialogDescription>

            <Form
                {...ProfileController.destroy.form()}
                options={{
                    preserveScroll: true,
                }}
                onError={() => passwordInput.current?.focus()}
                resetOnSuccess
                className="space-y-6"
            >
                {({ resetAndClearErrors, processing, errors }) => (
                    <>
                        <div className="grid gap-2">
                            <Label htmlFor="password" className="sr-only">
                                Senha
                            </Label>

                            <PasswordInput
                                id="password"
                                name="password"
                                ref={passwordInput}
                                placeholder="Senha"
                                autoComplete="current-password"
                            />

                            <InputError message={errors.password} />
                        </div>

                        <DialogFooter className="gap-2">
                            <DialogClose asChild>
                                <Button
                                    variant="secondary"
                                    onClick={() => resetAndClearErrors()}
                                >
                                    Cancelar
                                </Button>
                            </DialogClose>

                            <Button
                                variant="destructive"
                                disabled={processing}
                                asChild
                            >
                                <button
                                    type="submit"
                                    data-test="confirm-delete-user-button"
                                >
                                    Excluir conta
                                </button>
                            </Button>
                        </DialogFooter>
                    </>
                )}
            </Form>
        </DialogContent>
    );
}
