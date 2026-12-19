import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
    server: {
        // Force IPv4 localhost to avoid CSP issues with IPv6 [::1]
        host: '127.0.0.1',
        port: 5173,
        strictPort: true,
    },
});