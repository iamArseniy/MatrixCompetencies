import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue';
import path from 'path';
import { defineConfig } from 'vite';
import checker from 'vite-plugin-checker';

export default defineConfig({
    plugins: [
        vue(),
        tailwindcss(),
        checker({
            vueTsc: true,
            eslint: {
                lintCommand: 'eslint "./src/**/*.{ts,vue}"',
                useFlatConfig: true,
            },
        }),
    ],
    resolve: {
        alias: {
            '@': path.resolve(__dirname, './src'),
            '@ui': path.resolve(__dirname, './src/components/ui'),
            '@lu': path.resolve(__dirname, './src/components/lu'),
            '@lib': path.resolve(__dirname, './src/lib'),
            '@pages': path.resolve(__dirname, './src/pages'),
            '@common': path.resolve(__dirname, './src/common'),
            '@components': path.resolve(__dirname, './src/components'),
            '@composables': path.resolve(__dirname, './src/composables'),
        },
    },
});
