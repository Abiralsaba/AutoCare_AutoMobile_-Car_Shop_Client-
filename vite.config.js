import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import react from '@vitejs/plugin-react';

export default defineConfig({
    plugins: [
        laravel({ input: ['resources/css/app.css', 'resources/css/storefront.css', 'resources/css/workshop.css', 'resources/js/app.ts'], refresh: true }),
        tailwindcss(),
        react(),
    ],
});
