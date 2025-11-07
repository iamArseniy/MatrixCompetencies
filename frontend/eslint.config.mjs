import eslintConfigPrettier from 'eslint-config-prettier';
import { importX as importPlugin } from 'eslint-plugin-import-x';
import eslintPluginVue from 'eslint-plugin-vue';
import globals from 'globals';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import tseslint from 'typescript-eslint';
import vueEslintParser from 'vue-eslint-parser';

const __dirname = path.dirname(fileURLToPath(import.meta.url));

export default tseslint.config(
    {
        ignores: ['dist', 'node_modules', 'backend/**', '.vscode', '**/*.d.ts', 'src/components/ui/**'],
    },

    {
        plugins: {
            'import-x': importPlugin,
        },
        settings: {
            'import-x/resolver': {
                typescript: true,
                node: true,
            },
        },
        rules: {
            'no-console': 'off',
            // 'no-console': ['error', { allow: ['warn', 'error'] }],
            'no-debugger': 'warn',
            'no-param-reassign': ['warn'],
            'no-shadow': ['error', { allow: ['state'] }],
            curly: ['error', 'all'],
            radix: 'error',
            'no-magic-numbers': 'off',
            'no-eval': 'error',
            'no-implied-eval': 'error',
            'no-new-func': 'error',
            'no-script-url': 'error',
            'prefer-const': 'error',
            'no-var': 'error',
            'prefer-arrow-callback': 'warn',
            'prefer-template': 'warn',
            'prefer-spread': 'warn',
            'no-loop-func': 'error',
            'no-await-in-loop': 'off',
            'prefer-promise-reject-errors': 'error',
            'no-throw-literal': 'error',
            'no-async-promise-executor': 'off',
            'require-atomic-updates': 'off',
            'import-x/no-unresolved': 'off',
            'import-x/extensions': 'off',
            'import-x/no-extraneous-dependencies': ['error', { devDependencies: true }],
            'import-x/prefer-default-export': 'off',
        },
    },

    {
        files: ['**/*.{ts,tsx,vue}'],
        extends: [
            ...tseslint.configs.strictTypeChecked,
            ...eslintPluginVue.configs['flat/recommended'],
            eslintConfigPrettier,
        ],
        languageOptions: {
            parser: vueEslintParser,
            parserOptions: {
                parser: tseslint.parser,
                project: path.resolve(__dirname, 'tsconfig.eslint.json'),
                tsconfigRootDir: __dirname,
                extraFileExtensions: ['.vue'],
                sourceType: 'module',
                ecmaVersion: 2024,
            },
            globals: {
                ...globals.browser,
                ...globals.node,
            },
        },
        rules: {
            'no-unused-vars': 'off',
            'erasable-syntax-only/enums': 'off',
            '@typescript-eslint/no-unused-vars': 'off',
            '@typescript-eslint/no-explicit-any': 'off',
            '@typescript-eslint/strict-boolean-expressions': 'off',
            '@typescript-eslint/no-unsafe-assignment': 'off',
            '@typescript-eslint/no-unsafe-argument': 'off',
            '@typescript-eslint/no-redundant-type-constituents': 'off',
            '@typescript-eslint/no-unnecessary-condition': 'off',
            '@typescript-eslint/no-unsafe-member-access': 'off',
            '@typescript-eslint/no-unsafe-call': 'off',
            '@typescript-eslint/no-unsafe-return': 'off',
            '@typescript-eslint/prefer-nullish-coalescing': 'warn',
            '@typescript-eslint/prefer-optional-chain': 'warn',
            '@typescript-eslint/no-non-null-assertion': 'warn',
            '@typescript-eslint/consistent-type-imports': 'warn',
            '@typescript-eslint/no-unnecessary-type-assertion': 'warn',
            'no-unused-expressions': 'off',
            '@typescript-eslint/no-unused-expressions': 'off',
            '@typescript-eslint/restrict-template-expressions': 'off',
            '@typescript-eslint/no-confusing-void-expression': 'off',
            '@typescript-eslint/no-floating-promises': 'off',
            '@typescript-eslint/no-extraneous-class': 'off',
            '@typescript-eslint/no-misused-spread': 'off',
            '@typescript-eslint/prefer-promise-reject-errors': 'off',
            '@typescript-eslint/no-base-to-string': 'off',
            '@typescript-eslint/no-misused-promises': 'off',
            'vue/block-order': ['error', { order: ['template', 'script', 'style'] }],
            'vue/custom-event-name-casing': ['error', 'kebab-case'],
            'vue/match-component-file-name': ['error', { extensions: ['vue'], shouldMatchCase: true }],
            'vue/component-name-in-template-casing': ['error', 'PascalCase', { registeredComponentsOnly: false }],
            'vue/define-props-declaration': ['error', 'type-based'],
            'vue/require-default-prop': 'off',
            'vue/no-useless-v-bind': 'warn',
            'vue/no-static-inline-styles': 'warn',
            'vue/no-v-html': 'warn',
            'vue/no-template-target-blank': 'error',
            'vue/require-explicit-emits': 'error',
            'vue/no-ref-object-reactivity-loss': 'error',
            'vue/no-template-shadow': 'off',
            'vue/no-setup-props-reactivity-loss': 'off',
            'vue/html-self-closing': 'off',
            'vue/max-attributes-per-line': 'off',
            'vue/singleline-html-element-content-newline': 'off',
        },
    }
);
