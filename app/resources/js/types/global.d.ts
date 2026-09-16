import type { SharedPropsData } from '@/types/generated';

declare module 'react' {
    interface InputHTMLAttributes<T> {
        passwordrules?: string;
    }
}

declare module '@inertiajs/core' {
    export interface InertiaConfig {
        // Gerado de App\Data\SharedPropsData (composer types:generate).
        sharedPageProps: SharedPropsData & {
            [key: string]: unknown;
        };
    }
}
