import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue';
import path from 'path';

export default defineConfig({
    plugins: [
        vue(),
        tailwindcss(),
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/main/style.css',
                'resources/css/admin/main/style.css',
                'resources/css/admin/auth/style.css',
                'resources/css/admin/content/about/style.css',
                'resources/css/admin/content/audio/style.css',
                'resources/css/admin/content/common/style.css',
                'resources/css/admin/content/common/info/style.css',
                'resources/css/admin/content/common/marker/style.css',
                'resources/css/admin/content/common/notes/style.css',
                'resources/css/admin/content/consultations/style.css',
                'resources/css/admin/content/orders/style.css',
                'resources/css/admin/exchange/style.css',
                'resources/css/admin/menu/left/style.css',
                'resources/css/admin/panels/top/style.css',
                'resources/css/admin/panels/bottom/style.css',
                'resources/css/admin/parts/style.css',
                'resources/css/elements/basket/style.css',
                'resources/css/elements/buttons/close/style.css',
                'resources/css/elements/console/style.css',
                'resources/css/fonts/style.css',
                'resources/js/app.js',
                'resources/js/vue/entrypoints/admin/app.js', // админский бандл
            ],
            refresh: true,
        }),
    ],
    resolve: {
        alias: {
            '@': path.resolve(__dirname, 'resources/js/vue'),
        }
    },
    server: {
        host: '0.0.0.0',
        port: 5173,
    },
});
