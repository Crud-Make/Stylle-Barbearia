import inertia from '@inertiajs/vite';
import { wayfinder } from '@laravel/vite-plugin-wayfinder';
import babel from '@rolldown/plugin-babel';
import tailwindcss from '@tailwindcss/vite';
import react, { reactCompilerPreset } from '@vitejs/plugin-react';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import { fileURLToPath } from 'node:url';
import { defineConfig, lazyPlugins } from 'vite-plus';

/**
 * O front mora em frontend/ e o Laravel em backend/. O Vite roda aqui, mas publica o build e o
 * arquivo "hot" no public/ do backend, lê o .env de lá e o Wayfinder chama o artisan de lá.
 */
const backend = '../backend';

export default defineConfig({
    envDir: backend,
    resolve: {
        alias: { '@': fileURLToPath(new URL('./src', import.meta.url)) },
    },
    plugins: lazyPlugins(() => [
        laravel({
            input: ['src/app.css', 'src/app.tsx'],
            publicDirectory: `${backend}/public`,
            refresh: [
                `${backend}/resources/views/**`,
                `${backend}/routes/**`,
                `${backend}/lang/**`,
            ],
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        inertia(),
        react(),
        babel({
            presets: [reactCompilerPreset()],
        }),
        tailwindcss(),
        wayfinder({
            formVariants: true,
            path: 'src',
            command: `php ${backend}/artisan wayfinder:generate`,
            patterns: [
                `${backend}/routes/**/*.php`,
                `${backend}/app/**/Http/**/*.php`,
            ],
        }),
    ]),
    server: {
        watch: {
            ignored: [
                '**/.agents/**',
                '**/.claude/**',
                '**/.cursor/**',
                '**/.junie/**',
                '**/vendor/**',
            ],
        },
    },
    // Testes do front (Vitest via vp): lógica pura, como schemas Zod e utilitários.
    test: {
        include: ['src/**/*.test.{ts,tsx}'],
    },
    lint: {
        ignorePatterns: [
            'vendor/**',
            'node_modules/**',
            'public/**',
            'bootstrap/ssr/**',
            'tailwind.config.js',
            'src/actions/**',
            'src/components/ui/*',
            'src/routes/**',
            'src/wayfinder/**',
        ],
        options: {
            denyWarnings: true,
            typeAware: true,
        },
    },
    fmt: {
        printWidth: 80,
        tabWidth: 4,
        singleQuote: true,
        semi: true,
        singleAttributePerLine: false,
        htmlWhitespaceSensitivity: 'css',
        // Arquivos gerados por ferramenta: o formatador brigaria com quem os regrava.
        ignorePatterns: ['.github/**', 'src/components/ui/*'],
        sortTailwindcss: {
            functions: ['clsx', 'cn', 'cva'],
            entryPoint: 'src/app.css',
        },
    },
});
