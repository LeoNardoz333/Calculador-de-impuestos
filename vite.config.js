import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import path from 'node:path';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.ts',
                'resources/js/auth/index.ts'
            ],
            refresh: true,
        }),
    ],
    resolve: {
        alias: {
            '-bootstrap': path.resolve(import.meta.dirname, 'node_modules/bootstrap'),
            '-bootstrap-icons': path.resolve(import.meta.dirname, 'node_modules/bootstrap-icons'),
        },
    },
});
