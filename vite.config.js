import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';
import compression from 'vite-plugin-compression';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            fonts: [
                bunny('Inter', {
                    weights: [300, 400, 500, 600, 700],
                    optimizedFallbacks: false,
                }),
                bunny('Montserrat', {
                    weights: [300, 400, 500, 600, 700, 800],
                    optimizedFallbacks: false,
                }),
            ],
        }),
        tailwindcss(),
        compression({
            algorithm: 'gzip',
            ext: '.gz',
            threshold: 1024,
        }),
        compression({
            algorithm: 'brotliCompress',
            ext: '.br',
            threshold: 1024,
        }),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
    build: {
        chunkSizeWarningLimit: 1000,
    },
});
