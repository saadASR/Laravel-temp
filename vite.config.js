import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css',
                    'resources/js/app.js',
                    'resources/css/startbootstrap/admin/sb-admin-2.css',
                    'resources/js/startbootstrap/admin/sb-admin-2.js'
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
