import type { ReactNode } from 'react';

/** Uma parte da tela do caixa num cartão, para a lista, as saídas e as entradas não se misturarem. */
export default function SecaoDoCaixa({ children }: { children: ReactNode }) {
    return (
        <section className="bg-card flex flex-col gap-3 rounded-xl border p-4 shadow-sm md:p-5">
            {children}
        </section>
    );
}
