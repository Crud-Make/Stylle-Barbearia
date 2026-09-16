import Campo from '@/components/cadastros/campo';

/** Observação livre do horário ("kids", nome de quem não tem cadastro). */
export default function CampoDeObservacao({ erro }: { erro?: string }) {
    return (
        <Campo id="observacao" rotulo="Observação" erro={erro}>
            <textarea
                id="observacao"
                name="observacao"
                rows={2}
                maxLength={500}
                placeholder="Ex.: kids, cliente novo, vem com o filho"
                className="border-input placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-ring/50 dark:bg-input/30 w-full rounded-md border bg-transparent px-3 py-2 text-sm shadow-xs outline-none focus-visible:ring-[3px]"
            />
        </Campo>
    );
}
