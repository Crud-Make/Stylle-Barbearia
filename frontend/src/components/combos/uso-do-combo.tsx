import { Checkbox } from '@/components/ui/checkbox';
import type { ComboDoClienteData } from '@/types';

/** Combo do cliente no atendimento: o saldo e a escolha de usar; usando, manda a assinatura. */
export default function UsoDoCombo({
    combo,
    usar,
    aoMudar,
}: {
    combo: ComboDoClienteData;
    usar: boolean;
    aoMudar: (usar: boolean) => void;
}) {
    return (
        <label className="flex items-start gap-3 rounded-lg border border-emerald-500/50 bg-emerald-50 px-4 py-3 text-sm dark:bg-emerald-950/40">
            {usar && (
                <input
                    type="hidden"
                    name="assinatura_id"
                    value={combo.assinaturaId}
                />
            )}
            <Checkbox
                checked={usar}
                onCheckedChange={(v) => aoMudar(v === true)}
                className="mt-0.5"
            />
            <span className="flex flex-col gap-0.5">
                <span className="font-semibold text-emerald-800 dark:text-emerald-300">
                    🎟️ Usar o {combo.plano} · restam {combo.restam} de{' '}
                    {combo.total}
                </span>
                <span className="text-muted-foreground">
                    O serviço do combo sai de graça
                    {combo.sobrancelhaDisponivel
                        ? ', a sobrancelha também (grátis uma vez)'
                        : ''}{' '}
                    e os extras pela metade.
                </span>
            </span>
        </label>
    );
}
