import type { ComboDoClienteData } from '@/types';

/**
 * Aviso de que o cliente tem combo (plano) ativo, com o saldo. Usar é no botão "Plano" do
 * pagamento; usando, a assinatura vai junto.
 */
export default function UsoDoCombo({
    combo,
    usar,
}: {
    combo: ComboDoClienteData;
    usar: boolean;
}) {
    return (
        <div className="flex flex-col gap-0.5 rounded-lg border border-emerald-500/50 bg-emerald-50 px-4 py-3 text-sm dark:bg-emerald-950/40">
            {usar && (
                <input
                    type="hidden"
                    name="assinatura_id"
                    value={combo.assinaturaId}
                />
            )}
            <span className="font-semibold text-emerald-800 dark:text-emerald-300">
                🎟️ Tem o {combo.plano} · restam {combo.restam} de {combo.total}
            </span>
            <span className="text-muted-foreground">
                {usar
                    ? 'Vai usar 1 do plano: o serviço do combo sai de graça'
                    : 'Para usar, toque em Plano no pagamento: o serviço do combo sai de graça'}
                {combo.sobrancelhaDisponivel
                    ? ', a sobrancelha também (grátis uma vez)'
                    : ''}{' '}
                e os extras pela metade.
            </span>
        </div>
    );
}
