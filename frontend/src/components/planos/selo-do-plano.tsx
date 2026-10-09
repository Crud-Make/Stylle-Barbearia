import { corDoPlano, emojiDoPlano } from '@/lib/planos';
import { cn } from '@/lib/utils';

/** Selo com o nome do plano do cliente e a cor dele: Master dourado, Premium roxo, VIP azul. */
export default function SeloDoPlano({ plano }: { plano: string }) {
    return (
        <span
            className={cn(
                'inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-xs font-bold whitespace-nowrap text-white',
                corDoPlano(plano),
            )}
        >
            {emojiDoPlano(plano)} {plano}
        </span>
    );
}
