import { defineConfig } from 'vite';
import { resolve } from 'path';

export default defineConfig({
    build: {
        lib: {
            entry: resolve(__dirname, 'assets/js/app.js'),
            name: 'TailBoot',
            fileName: (format) => `tailboot.${format === 'es' ? 'js' : 'umd.js'}`,
            formats: ['es', 'umd']
        },
        outDir: 'dist',
        emptyOutDir: false,
        rollupOptions: {
            output: {
                inlineDynamicImports: true
            }
        },
        minify: 'terser',
        sourcemap: true,
    },
    resolve: {
        alias: {
            '@': resolve(__dirname, 'assets')
        }
    }
});
