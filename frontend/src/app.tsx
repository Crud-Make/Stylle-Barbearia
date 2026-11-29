import { createInertiaApp } from '@inertiajs/react';
import { Toaster } from '@/components/ui/sonner';
import { TooltipProvider } from '@/components/ui/tooltip';
import { initializeTheme } from '@/hooks/use-appearance';
import AgendaLayout from '@/layouts/agenda-layout';
import AppLayout from '@/layouts/app-layout';
import AuthLayout from '@/layouts/auth-layout';
import BarbeirosLayout from '@/layouts/barbeiros-layout';
import MeuLayout from '@/layouts/meu-layout';
import SettingsLayout from '@/layouts/settings/layout';

/** Nome da barbearia desta instalação, posto no <head> pelo app.blade.php (config/marca.php). */
const appName =
    document.querySelector<HTMLMetaElement>('meta[name="application-name"]')
        ?.content ?? 'Barbearia';

void createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    layout: (name) => {
        switch (true) {
            case name === 'welcome':
            case name.startsWith('agendar/'):
                return null;
            case name.startsWith('auth/'):
                return AuthLayout;
            case name.startsWith('meu/'):
                return MeuLayout;
            case name.startsWith('barbeiros/'):
                return BarbeirosLayout;
            case name.startsWith('agenda/'):
                return AgendaLayout;
            case name.startsWith('settings/'):
                return [AppLayout, SettingsLayout];
            default:
                return AppLayout;
        }
    },
    strictMode: true,
    withApp(app) {
        return (
            <TooltipProvider delayDuration={0}>
                {app}
                <Toaster />
            </TooltipProvider>
        );
    },
    progress: {
        color: '#4B5563',
    },
});

// This will set light / dark mode on load...
initializeTheme();
