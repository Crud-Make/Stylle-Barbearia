import { formatarCentavos } from '@/lib/formato';
import type { ComboDoClienteData } from '@/types';
import { emojiDoPlano } from '@/lib/planos';

/** "Cabelo 3 de 4 · Barba 4 de 4" no plano mensal; "restam 3 de 4" no combo. */
export function saldoDoPlano(combo: ComboDoClienteData): string {
    return combo.mensal
        ? combo.saldos
              .map((s) => `${s.servico} ${s.restam} de ${s.total}`)
              .join(' · ')
        : `restam ${combo.restam} de ${combo.total}`;
}

/**
 * Cliente VIP: tem combo ou plano ativo. Mostra o selo, o saldo e quanto vale cada uso (o preço
 * do plano dividido pelos usos, que conta para o barbeiro). Usar é no botão "Plano" do pagamento,
 * que já vem escolhido; usando, a assinatura vai junto.
 */
export default function UsoDoCombo({
    combo,
    usar,
}: {
    combo: ComboDoClienteData;
    usar: boolean;
}) {
    const valor = formatarCentavos(combo.valorPorUsoCentavos);

    return (
        <div className="flex flex-col gap-1 rounded-lg border border-amber-500/60 bg-amber-50 px-4 py-3 text-sm dark:bg-amber-950/40">
            {usar && (
                <input
                    type="hidden"
                    name="assinatura_id"
                    value={combo.assinaturaId}
                />
            )}
            <span className="flex flex-wrap items-center gap-2 font-semibold text-amber-900 dark:text-amber-200">
                <span className="rounded-full bg-amber-500 px-2 py-0.5 text-xs font-bold tracking-wide text-white">
                    ⭐ VIP
                </span>
                {emojiDoPlano(combo.plano)} {combo.plano} ·{' '}
                {saldoDoPlano(combo)}
            </span>
            <span className="text-muted-foreground">
                {usar
                    ? `Vai usar o plano: cada serviço dele entra a ${valor} do plano, sem cobrar na hora`
                    : 'Pagando à parte: o saldo do plano fica guardado'}
                {usar && !combo.mensal && combo.sobrancelhaDisponivel
                    ? ', a sobrancelha sai de graça (uma vez)'
                    : ''}
                {usar && !combo.mensal ? ' e os extras pela metade' : ''}.
            </span>
        </div>
    );
}
