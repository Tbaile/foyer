import { globalIgnores } from 'eslint/config';
import {
    defineConfigWithVueTs,
    vueTsConfigs,
} from '@vue/eslint-config-typescript';
import prettierRecommended from 'eslint-plugin-prettier/recommended';
import pluginVue from 'eslint-plugin-vue';

// As create-vue's eslint.config.ts, with flat/recommended-error in place of flat/essential.
export default defineConfigWithVueTs(
    {
        name: 'app/files-to-lint',
        files: ['resources/**/*.{vue,ts,mts,tsx}'],
    },

    globalIgnores([
        // Declaration merging for Inertia and vue-i18n needs the empty interfaces the linter rejects.
        'resources/js/types/global.d.ts',
        'resources/js/actions/**',
        'resources/js/routes/**',
        'resources/js/wayfinder/**',
    ]),

    pluginVue.configs['flat/recommended-error'],
    vueTsConfigs.recommended,

    {
        name: 'app/import-sorting',
        rules: {
            // Reported only: its fix can't reorder import lines, so they're sorted by hand.
            'sort-imports': 'warn',
        },
    },

    {
        // Inertia pages are named after their routes, like Dashboard or users/Index.
        name: 'app/pages',
        files: ['resources/js/pages/**/*.vue'],
        rules: {
            'vue/multi-word-component-names': 'off',
        },
    },

    // Formats with Prettier through ESLint, and turns off the ESLint rules about layout.
    prettierRecommended,
);
