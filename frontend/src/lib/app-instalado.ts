/** Se o sistema está aberto como app instalado no celular (PWA), e não numa aba do navegador. */
export function emAppInstalado(): boolean {
    return (
        typeof window !== 'undefined' &&
        window.matchMedia('(display-mode: standalone)').matches
    );
}
