import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue2';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/client.css',
                'resources/js/admin/app.js',
                'resources/js/client/app.js',
            ],
            refresh: true,
        }),
        vue(),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
    build: {
        // Use esbuild for faster minification (built-in)
        minify: 'esbuild',
        // Split chunks for better caching
        rollupOptions: {
            output: {
                manualChunks: {
                    'vendor': ['vue', 'vue-router', 'axios'],
                },
            },
        },
        // Generate smaller chunks
        chunkSizeWarningLimit: 500,
        // Enable source maps for debugging (optional, remove for smaller builds)
        sourcemap: false,
    },
});
