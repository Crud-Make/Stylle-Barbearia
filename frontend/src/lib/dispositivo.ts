const navegadores = [
    { pattern: /Edg|Edge/, name: 'Edge' },
    { pattern: /OPR|Opera|OPiOS/, name: 'Opera' },
    { pattern: /Firefox|FxiOS/, name: 'Firefox' },
    { pattern: /Chrome|CriOS/, name: 'Chrome' },
    { pattern: /Safari/, name: 'Safari' },
];

const sistemas = [
    { pattern: /iPhone/, name: 'iPhone' },
    { pattern: /iPad|Macintosh(?=.*Mobile)/, name: 'iPad' },
    { pattern: /Android/, name: 'Android' },
    { pattern: /Mac/, name: 'Mac' },
    { pattern: /Windows/, name: 'Windows' },
];

/**
 * Nome sugerido para uma chave de acesso a partir do user agent, como "Chrome no Windows".
 * Vazio quando não reconhece nem o navegador nem o sistema.
 */
export function nomeDoDispositivo(userAgent: string): string {
    const navegador = navegadores.find(({ pattern }) =>
        pattern.test(userAgent),
    )?.name;
    const sistema = sistemas.find(({ pattern }) =>
        pattern.test(userAgent),
    )?.name;

    return [navegador, sistema].filter(Boolean).join(' no ') || '';
}
