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
                // Títulos de destaque, no estilo do "STALLY'S" da logo.
                bunny('Cinzel', {
                    weights: [600, 700],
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
        // Regras de tamanho e de responsabilidade do front (backend/.ai/guidelines/frontend.md).
        // Travadas por backend/tests/Arch/ValvulasDeEscapeTest.php: afrouxar é decisão do usuário.
        overrides: [
            {
                // Componente, página, hook ou módulo grande demais: quebre em partes menores.
                files: ['src/**/*.ts', 'src/**/*.tsx'],
                rules: {
                    'max-lines': [
                        'error',
                        { max: 150, skipBlankLines: true, skipComments: true },
                    ],
                    'max-lines-per-function': [
                        'error',
                        { max: 80, skipBlankLines: true, skipComments: true },
                    ],
                },
            },
            {
                // Página só compõe: validação vem de src/schemas, lógica de src/lib e src/hooks.
                files: ['src/pages/**'],
                rules: {
                    'no-restricted-imports': [
                        'error',
                        {
                            paths: [
                                {
                                    name: 'zod',
                                    message:
                                        'Schema de validação fica em src/schemas; a página só importa o schema pronto.',
                                },
                            ],
                            patterns: [
                                {
                                    group: ['@/pages/*', '@/pages/**'],
                                    message:
                                        'Página não importa outra página: extraia o trecho comum para src/components.',
                                },
                            ],
                        },
                    ],
                },
            },
            {
                // Componente e layout não conhecem páginas.
                files: ['src/components/**', 'src/layouts/**'],
                rules: {
                    'no-restricted-imports': [
                        'error',
                        {
                            patterns: [
                                {
                                    group: ['@/pages/*', '@/pages/**'],
                                    message:
                                        'Componente e layout não importam páginas; a dependência é da página para o componente.',
                                },
                            ],
                        },
                    ],
                },
            },
            {
                // Hook é lógica de estado: sem JSX de componente, layout ou página.
                files: ['src/hooks/**'],
                rules: {
                    'no-restricted-imports': [
                        'error',
                        {
                            patterns: [
                                {
                                    group: [
                                        '@/pages/*',
                                        '@/pages/**',
                                        '@/components/*',
                                        '@/components/**',
                                        '@/layouts/*',
                                        '@/layouts/**',
                                    ],
                                    message:
                                        'Hook não importa página, componente nem layout.',
                                },
                            ],
                        },
                    ],
                },
            },
            {
                // lib, schemas e types são lógica pura, testável sem React nem Inertia.
                files: ['src/lib/**', 'src/schemas/**', 'src/types/**'],
                rules: {
                    'no-restricted-imports': [
                        'error',
                        {
                            paths: [
                                {
                                    name: 'react',
                                    message:
                                        'src/lib, src/schemas e src/types são lógica pura: sem React (import type é permitido).',
                                    allowTypeImports: true,
                                },
                                {
                                    name: '@inertiajs/react',
                                    message:
                                        'src/lib, src/schemas e src/types são lógica pura: sem Inertia (import type é permitido).',
                                    allowTypeImports: true,
                                },
                            ],
                            patterns: [
                                {
                                    group: [
                                        '@/pages/*',
                                        '@/pages/**',
                                        '@/components/*',
                                        '@/components/**',
                                        '@/layouts/*',
                                        '@/layouts/**',
                                        '@/hooks/*',
                                        '@/hooks/**',
                                    ],
                                    message:
                                        'Lógica pura não importa tela, componente, layout nem hook.',
                                },
                            ],
                        },
                    ],
                },
            },
            {
                // Arquivo de teste descreve muitos casos num describe só.
                files: ['src/**/*.test.ts', 'src/**/*.test.tsx'],
                rules: {
                    'max-lines': 'off',
                    'max-lines-per-function': 'off',
                },
            },
            {
                // Gerado por `composer types:generate` (um tipo por Data): cresce com o domínio e não se edita à mão.
                files: ['src/types/generated.ts'],
                rules: {
                    'max-lines': 'off',
                },
            },
        ],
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
