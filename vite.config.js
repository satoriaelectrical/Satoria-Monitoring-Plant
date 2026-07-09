import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import path from 'path';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
            ],
            refresh: true,
        }),
    ],
    resolve: {
        alias: {
            '@libs': path.resolve(__dirname, 'vendor/libs'),
            '@vendorjs': path.resolve(__dirname, 'vendor/js'),
            '@js': path.resolve(__dirname, 'resources/js'),
        },
    },
    build: {
        rollupOptions: {
            external: [
            ],
            output: {
                entryFileNames: 'assets/js/[name].bundle.js',
                chunkFileNames: 'assets/js/[name].bundle.js',
                assetFileNames: ({ name }) => {
                    if (/\.css$/.test(name ?? '')) {
                        return 'assets/css/[name].bundle.css';
                    }
                    return 'assets/build/[name].[ext]';
                },
            },
        },
    },
});
