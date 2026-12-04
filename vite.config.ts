import inertia from "@inertiajs/vite";
import babel from "@rolldown/plugin-babel";
import tailwindcss from "@tailwindcss/vite";
import react, { reactCompilerPreset } from "@vitejs/plugin-react";
import laravel from "laravel-vite-plugin";
import { bunny } from "laravel-vite-plugin/fonts";
import { defineConfig } from "vite";
import { fileURLToPath } from "node:url";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                "resources/css/app.css",
                "resources/js/app.tsx",
                "resources/css/filament/admin/theme.css",
            ],
            refresh: true,
            fonts: [
                bunny("Plus Jakarta Sans", {
                    weights: [400, 500, 600, 700],
                    preload: false,
                }),
                bunny("Inter", {
                    weights: [400, 500, 600, 700],
                    preload: false,
                }),
            ],
        }),

        inertia(),

        react(),

        babel({
            presets: [reactCompilerPreset()],
        }),

        tailwindcss(),

    ],

    resolve: {
        alias: {
            '@': fileURLToPath(new URL("./resources/js", import.meta.url)),
        },
    },

    optimizeDeps: {
        include: [
            "react",
            "react-dom",
            "react-dom/client",
            "@inertiajs/react",
            "lucide-react",
            "sonner",
        ],
    },

    build: {
        rolldownOptions: {
            output: {
                codeSplitting: {
                    groups: [
                        {
                            name: "react",
                            test: /node_modules[\\/](react|react-dom|scheduler)[\\/]/,
                            priority: 20,
                        },
                        {
                            name: "inertia",
                            test: /node_modules[\\/]@inertiajs[\\/]/,
                            priority: 15,
                        },
                        {
                            name: "lucide",
                            test: /node_modules[\\/]lucide-react[\\/]/,
                            priority: 12,
                        },
                        {
                            name: "radix",
                            test: /node_modules[\\/]@radix-ui[\\/]/,
                            priority: 10,
                        },
                        {
                            name: "vendor",
                            test: /node_modules[\\/]/,
                            priority: 5,
                            minSize: 20 * 1024,
                        },
                    ],
                },
            },
        },
    },

    server: {
        watch: {
            ignored: [
                "**/.agents/**",
                "**/.claude/**",
                "**/.cursor/**",
                "**/.junie/**",
                "**/vendor/**",
                "**/storage/**",
                "**/bootstrap/cache/**",
            ],
        },
        warmup: {
            clientFiles: ["./resources/js/app.tsx"],
        },
    },
});
