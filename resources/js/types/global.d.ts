import type { Directive } from 'vue';
import type { Toast } from '@/composables/useToasts';
import type { ImportResult } from '@/types/attendees';
import type { Auth } from '@/types/auth';
import type { DatetimeSchema, MessageSchema, NumberSchema } from '@/i18n';

// Extend ImportMeta interface for Vite...
declare module 'vite/client' {
    interface ImportMetaEnv {
        readonly VITE_APP_NAME: string;
        [key: string]: string | boolean | undefined;
    }

    interface ImportMeta {
        readonly env: ImportMetaEnv;
        readonly glob: <T>(pattern: string) => Record<string, () => Promise<T>>;
    }
}

declare module '@inertiajs/core' {
    export interface InertiaConfig {
        sharedPageProps: {
            name: string;
            locale: string;
            auth: Auth;
            sidebarOpen: boolean;
            [key: string]: unknown;
        };
        flashDataType: {
            // Set once when an admin creates a user, see UserController::store()
            temporaryPassword?: { name: string; password: string };
            // Flashed by controllers after an action, shown by AppLayout
            toast?: Toast;
            // What an import of attendees changed, see AttendeeImportController::store()
            importResult?: ImportResult;
            // The walk-in just added and checked in at the desk, see CheckInController::storeWalkIn()
            checkedIn?: { id: number; first_name: string; last_name: string };
        };
    }
}

// Autocompletes t(), d() and n() keys from the English files (unknown keys still compile; vue-i18n warns at runtime)
declare module 'vue-i18n' {
    export interface DefineLocaleMessage extends MessageSchema {}
    export interface DefineDateTimeFormat extends DatetimeSchema {}
    export interface DefineNumberFormat extends NumberSchema {}
}

declare module 'vue' {
    interface GlobalDirectives {
        vFocus: Directive<HTMLElement, boolean | undefined>;
    }

    interface ComponentCustomProperties {
        $inertia: typeof Router;
        $page: Page;
        $headManager: ReturnType<typeof createHeadManager>;
    }
}
