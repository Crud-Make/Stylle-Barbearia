/**
 * Máscara do aniversário enquanto se digita: só dígitos, com as barras no lugar
 * ("2209" → "22/09", "22091995" → "22/09/1995"). Quem confere se a data existe é o servidor.
 */
export function mascararAniversario(digitado: string): string {
    const digitos = digitado.replace(/\D/g, '').slice(0, 8);

    return [digitos.slice(0, 2), digitos.slice(2, 4), digitos.slice(4)]
        .filter((parte) => parte !== '')
        .join('/');
}
