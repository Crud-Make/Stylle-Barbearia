/**
 * Nome digitado na busca sem ninguém escolhido: vai junto com o horário como cliente novo (só o
 * nome), para o cliente ser salvo sozinho. Número sem letra não é nome, e aí nada é salvo.
 */
export default function ClientePeloNomeDigitado({ termo }: { termo: string }) {
    const nome = termo.trim();

    if (!/\p{L}/u.test(nome)) {
        return null;
    }

    return (
        <>
            <input type="hidden" name="cliente_novo[nome]" value={nome} />
            <p className="text-muted-foreground text-xs">
                Se ninguém da lista for escolhido, “{nome}” é salvo como cliente
                novo ao marcar.
            </p>
        </>
    );
}
