export const FUSO = 'America/Sao_Paulo';

/** Dia de hoje em ISO ("AAAA-MM-DD") no fuso da barbearia. */
export function hojeIso(agora: Date = new Date()): string {
    return agora.toLocaleDateString('en-CA', { timeZone: FUSO });
}

/** Minutos desde a meia-noite no fuso da barbearia: 14:05 → 845. */
export function minutoDoDia(agora: Date = new Date()): number {
    const [h, m] = agora
        .toLocaleTimeString('en-GB', { timeZone: FUSO, hour12: false })
        .split(':')
        .map(Number);

    return (h % 24) * 60 + m;
}

/** "2026-09-16" + 1 → "2026-09-17", atravessando mês e ano. */
export function somarDias(iso: string, dias: number): string {
    const data = new Date(`${iso}T12:00:00Z`);
    data.setUTCDate(data.getUTCDate() + dias);

    return data.toISOString().slice(0, 10);
}

/** ISO → Date ao meio-dia local, para o calendário não escorregar de dia por fuso. */
export function paraData(iso: string): Date {
    const [ano, mes, dia] = iso.split('-').map(Number);

    return new Date(ano, mes - 1, dia, 12);
}

/** Date do calendário (dia local) → ISO. */
export function paraIso(data: Date): string {
    const mes = String(data.getMonth() + 1).padStart(2, '0');
    const dia = String(data.getDate()).padStart(2, '0');

    return `${data.getFullYear()}-${mes}-${dia}`;
}

/** "2026-09-16" → { semana: "qua", dia: "16" }. */
export function partesDoDia(iso: string): { semana: string; dia: string } {
    const semana = paraData(iso)
        .toLocaleDateString('pt-BR', { weekday: 'short' })
        .replace('.', '');

    return { semana, dia: iso.slice(8, 10) };
}

/** "2026-09-16" → "16 de set.". */
export function formatarDiaCurto(iso: string): string {
    return paraData(iso).toLocaleDateString('pt-BR', {
        day: 'numeric',
        month: 'short',
    });
}

/** "2026-09-17" → "17/09". */
export function formatarDiaMes(iso: string): string {
    return paraData(iso).toLocaleDateString('pt-BR', {
        day: '2-digit',
        month: '2-digit',
    });
}

/** "2026-09" + 1 → "2026-10", atravessando o ano. */
export function somarMeses(mes: string, meses: number): string {
    const [ano, m] = mes.split('-').map(Number);
    const data = new Date(Date.UTC(ano, m - 1 + meses, 1));

    return data.toISOString().slice(0, 7);
}

/** "2026-09" → "Setembro de 2026". */
export function formatarMes(mes: string): string {
    const texto = paraData(`${mes}-01`).toLocaleDateString('pt-BR', {
        month: 'long',
        year: 'numeric',
    });

    return texto.charAt(0).toUpperCase() + texto.slice(1);
}
