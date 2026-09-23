/**
 * Telefone digitado em E.164, como o servidor guarda (App\Support\Telefone): aceita máscara, zero
 * de operadora e o 55 sem o sinal de mais. Número com + só perde a máscara. null quando não dá
 * para reconhecer um telefone inteiro.
 */
export function telefoneE164(digitado: string): string | null {
    const digitos = digitado.replace(/\D/g, '');

    if (digitado.trim().startsWith('+')) {
        return digitos.length >= 8 && digitos.length <= 15
            ? `+${digitos}`
            : null;
    }

    const semZero = digitos.replace(/^0+/, '');

    if (semZero.length === 10 || semZero.length === 11) {
        return `+55${semZero}`;
    }

    if (
        (semZero.length === 12 || semZero.length === 13) &&
        semZero.startsWith('55')
    ) {
        return `+${semZero}`;
    }

    return null;
}

/**
 * Formas do mesmo celular brasileiro guardado: com e sem o 9 depois do DDD, para achar quem
 * digitou o número antigo de 8 dígitos. Outro telefone fica como está.
 */
function formasDoGuardado(guardado: string): string[] {
    const celular = /^\+55(\d{2})9(\d{8})$/.exec(guardado);

    return celular === null
        ? [guardado]
        : [guardado, `+55${celular[1]}${celular[2]}`];
}

/** Se o número digitado, inteiro e em qualquer formato, é o telefone guardado. */
export function mesmoTelefone(guardado: string, digitado: string): boolean {
    const numero = telefoneE164(digitado);

    return numero !== null && formasDoGuardado(guardado).includes(numero);
}

/**
 * Se o pedaço digitado aparece no telefone guardado, ignorando máscara, zero de operadora e o
 * 55 do começo; com `minimo` dígitos, no mínimo.
 */
export function telefoneContem(
    guardado: string,
    digitado: string,
    minimo = 1,
): boolean {
    const digitos = digitado.replace(/\D/g, '').replace(/^0+/, '');
    const pedaco =
        digitos.length >= 12 && digitos.startsWith('55')
            ? digitos.slice(2)
            : digitos;

    return (
        pedaco.length >= minimo &&
        formasDoGuardado(guardado).some((forma) => forma.includes(pedaco))
    );
}

/**
 * O único cliente com este número, quando o digitado é um telefone inteiro; null se não é
 * telefone, se ninguém tem o número ou se mais de um tem.
 */
export function clientePeloTelefone<T extends { telefone: string | null }>(
    clientes: T[],
    digitado: string,
): T | null {
    if (telefoneE164(digitado) === null) {
        return null;
    }

    const donos = clientes.filter(
        (c) => c.telefone !== null && mesmoTelefone(c.telefone, digitado),
    );

    return donos.length === 1 ? donos[0] : null;
}
