<?php

namespace Doppar\Foyer;

enum Stack: string
{
    case Ripple = 'ripple';
    case React = 'react';
    case Vue = 'vue';
    case Svelte = 'svelte';

    /**
     * Determine if the pages are drawn in the browser by Inertia.
     *
     * @return bool
     */
    public function usesInertia(): bool
    {
        return $this !== self::Ripple;
    }

    /**
     * Get the name to show.
     *
     * @return string
     */
    public function label(): string
    {
        return $this->usesInertia() ? 'Inertia with ' . $this->name : $this->name;
    }

    /**
     * Get the Composer package the pages need.
     *
     * @return string
     */
    public function package(): string
    {
        return $this->usesInertia() ? 'doppar/inertia-bridge' : 'doppar/ripple';
    }

    /**
     * Get the launcher of that package.
     *
     * @return string
     */
    public function launcher(): string
    {
        return $this->usesInertia() ? 'Doppar\InertiaBridge\InertiaLauncher' : 'Doppar\Ripple\RippleLauncher';
    }

    /**
     * Get the file that starts the pages in the browser.
     *
     * @return string
     */
    public function entry(): string
    {
        return 'templates/client/foyer/main.' . ($this === self::React ? 'tsx' : 'ts');
    }

    /**
     * Get the npm packages the pages need.
     *
     * @return array{dependencies: array<string, string>, devDependencies: array<string, string>}
     */
    public function npmPackages(): array
    {
        [$dependencies, $devDependencies] = match ($this) {
            self::Ripple => [[], []],
            self::React => [
                ['@inertiajs/react' => '^3.0.0', 'react' => '^19.0.0', 'react-dom' => '^19.0.0'],
                ['@types/react' => '^19.0.0', '@types/react-dom' => '^19.0.0', '@vitejs/plugin-react' => '^5.0.0'],
            ],
            self::Vue => [
                ['@inertiajs/vue3' => '^3.0.0', 'vue' => '^3.5.0'],
                ['@vitejs/plugin-vue' => '^6.0.0'],
            ],
            self::Svelte => [
                ['@inertiajs/svelte' => '^3.0.0', 'svelte' => '^5.0.0'],
                ['@sveltejs/vite-plugin-svelte' => '^6.0.0'],
            ],
        };

        if ($this->usesInertia()) {
            $devDependencies += ['typescript' => '^5.7.0', 'vite' => '^7.0.0'];
        }

        return ['dependencies' => $dependencies, 'devDependencies' => $devDependencies];
    }

    /**
     * Get the Vite plugin of the frontend framework.
     *
     * @return array{import: string, call: string, package: string}
     */
    public function vitePlugin(): array
    {
        return match ($this) {
            self::Vue => ['import' => "import vue from '@vitejs/plugin-vue';", 'call' => 'vue()', 'package' => '@vitejs/plugin-vue'],
            self::Svelte => [
                'import' => "import { svelte } from '@sveltejs/vite-plugin-svelte';",
                'call' => 'svelte()',
                'package' => '@sveltejs/vite-plugin-svelte',
            ],
            default => ['import' => "import react from '@vitejs/plugin-react';", 'call' => 'react()', 'package' => '@vitejs/plugin-react'],
        };
    }
}
