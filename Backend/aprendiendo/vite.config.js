import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import path from 'path'; // Asegúrate de que 'path' esté importado

export default defineConfig({
    plugins: [
        laravel({
            input: 'resources/js/app.ts',
            ssr: 'resources/js/ssr.ts',
            refresh: true,
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
    ],
    resolve: {
        alias: {
            '@': path.resolve(__dirname, './resources/js'), // Esta es la línea clave
            'ziggy-js': path.resolve(__dirname, './vendor/tightenco/ziggy'), // Si también usas Ziggy aquí
        },
    },
    server: {
        host: '0.0.0.0', // Escuchar en todas las interfaces
        port: 5173, // Puerto de Vite
        hmr: {
            host: 'localhost', // Host para Hot Module Replacement
        },
    },
});
