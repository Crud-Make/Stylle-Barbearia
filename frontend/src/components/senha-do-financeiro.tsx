import InputError from '@/components/input-error';
import PasswordInput from '@/components/password-input';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { useSenhaDoFinanceiro } from '@/hooks/use-senha-do-financeiro';

/** O modal da senha do Financeiro, montado uma vez no layout; os menus abrem ao tocar em Financeiro. */
export default function SenhaDoFinanceiro() {
    const { aberto, mudarAberto, entrar, http } = useSenhaDoFinanceiro();

    return (
        <Dialog open={aberto} onOpenChange={mudarAberto}>
            <DialogContent className="sm:max-w-sm">
                <form onSubmit={entrar} className="flex flex-col gap-4">
                    <DialogHeader>
                        <DialogTitle>🔒 Financeiro</DialogTitle>
                        <DialogDescription>
                            Digite a senha do seu login para entrar.
                        </DialogDescription>
                    </DialogHeader>
                    <div className="grid gap-2">
                        <Label htmlFor="senha-do-financeiro">Senha</Label>
                        <PasswordInput
                            id="senha-do-financeiro"
                            name="password"
                            autoComplete="current-password"
                            autoFocus
                            value={http.data.password}
                            onChange={(evento) =>
                                http.setData('password', evento.target.value)
                            }
                        />
                        <InputError message={http.errors.password} />
                    </div>
                    <DialogFooter>
                        <Button
                            type="submit"
                            className="w-full"
                            disabled={http.processing}
                        >
                            {http.processing && <Spinner />}
                            Entrar
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    );
}
