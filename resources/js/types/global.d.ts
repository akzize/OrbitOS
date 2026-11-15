import type { Auth } from '@/types/auth';
import type { SpaceSummary } from '@/types/orbit';

declare module 'react' {
    interface InputHTMLAttributes<T> {
        passwordrules?: string;
    }
}

declare module '@inertiajs/core' {
    export interface InertiaConfig {
        sharedPageProps: {
            name: string;
            auth: Auth;
            sidebarOpen: boolean;
            spaces: SpaceSummary[];
            [key: string]: unknown;
        };
    }
}
