/** O que o topo do caixa oferece depois de aberto, para quem abre saber o que vem. */
const PASSOS = [
    { emoji: '✂️', titulo: 'Atendimentos', detalhe: 'Registrar atendimento' },
    {
        emoji: '🛍️',
        titulo: 'Loja e combos',
        detalhe: 'Vender produto ou combo',
    },
    { emoji: '💸', titulo: 'Saídas', detalhe: 'Registrar saída' },
] as const;

export default function DepoisDeAbrir() {
    return (
        <div className="flex flex-col gap-2">
            <span className="text-muted-foreground text-xs font-medium tracking-wide uppercase">
                Depois de abrir
            </span>
            <ul className="grid grid-cols-3 gap-2">
                {PASSOS.map((passo) => (
                    <li
                        key={passo.titulo}
                        className="bg-background/60 flex flex-col items-center gap-1 rounded-lg border p-3 text-center"
                    >
                        <span className="text-xl" aria-hidden>
                            {passo.emoji}
                        </span>
                        <span className="text-sm font-medium">
                            {passo.titulo}
                        </span>
                        <span className="text-muted-foreground hidden text-xs sm:block">
                            {passo.detalhe}
                        </span>
                    </li>
                ))}
            </ul>
        </div>
    );
}
