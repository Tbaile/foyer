import inertia from '@inertiajs/vite';
import VueI18nPlugin from '@intlify/unplugin-vue-i18n/vite';
import { wayfinder } from '@laravel/vite-plugin-wayfinder';
import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue';
import laravel from 'laravel-vite-plugin';
import { defineConfig, lazyPlugins } from 'vite-plus';
import { playwright } from 'vite-plus/test/browser-playwright';
import { resolve } from 'node:path';

export default defineConfig({
    plugins: lazyPlugins(() => [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.ts'],
            refresh: true,
        }),
        // Its SSR warm-up fails inside browser tests, which mount components without pages.
        process.env.VITEST ? null : inertia(),
        tailwindcss(),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
        VueI18nPlugin({
            include: resolve(import.meta.dirname, 'resources/js/locales/**'),
        }),
        wayfinder({
            formVariants: true,
        }),
    ]),
    ssr: {
        // vue-fontawesome ships CJS without "exports": left external, Node loads a second svg-core instance whose icon library is empty.
        noExternal: [
            '@nethesis/vue-components',
            '@fortawesome/vue-fontawesome',
        ],
    },
    server: {
        watch: {
            ignored: [
                '**/.agents/**',
                '**/.claude/**',
                '**/.cursor/**',
                '**/.junie/**',
                '**/vendor/**',
            ],
        },
    },
    test: {
        include: ['resources/js/**/*.test.ts'],
        browser: {
            enabled: true,
            provider: playwright(),
            headless: true,
            instances: [{ browser: 'chromium' }],
        },
    },
});
