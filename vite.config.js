import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css','resources/css/style-landing.css', 'resources/css/style-dash.css'
                ,'resources/css/style-login.css', 'resources/js/landing.js', 'resources/js/dash.js','resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
