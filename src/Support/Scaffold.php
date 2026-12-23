<?php

namespace Doppar\Foyer\Support;

use Doppar\Foyer\Stack;
use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

class Scaffold
{
    /**
     * Create a new Scaffold instance.
     *
     * @param Stack $stack
     */
    public function __construct(private readonly Stack $stack)
    {
    }

    /**
     * Get the files of the stack, by their path in the application.
     *
     * @return array<string, string>
     */
    public function files(): array
    {
        $files = $this->tree('shared', '');

        if (!$this->stack->usesInertia()) {
            return [
                ...$files,
                ...$this->tree('ripple', ''),
                'templates/views/foyer/icons.json' => $this->stub('assets/icons.json'),
                ...$this->assets('public/foyer', ['foyer.css', 'shell.js', 'ripple.js']),
            ];
        }

        $client = 'templates/client/foyer';

        return [
            ...$files,
            ...$this->tree('inertia/src', 'src'),
            ...$this->tree('inertia/runtime', 'runtime'),
            ...$this->tree('inertia/templates', 'templates'),
            ...$this->tree('inertia/client/shared', $client),
            ...$this->tree('inertia/client/' . $this->stack->value, $client),
            ...$this->assets($client, ['foyer.css', 'shell.js', 'icons.json']),
        ];
    }

    /**
     * Get the migrations of the stack, by the name they get after the date.
     *
     * @return array<string, string>
     */
    public function migrations(): array
    {
        $migrations = [];

        foreach (['add_account_columns_to_users_table', 'create_password_resets_table'] as $name) {
            $migrations[$name] = $this->stub("migrations/{$name}.php");
        }

        return $migrations;
    }

    /**
     * Read a stub.
     *
     * @param string $path
     * @return string
     */
    public function stub(string $path): string
    {
        return strtr((string) file_get_contents(self::path($path)), ['{{ entry }}' => $this->stack->entry()]);
    }

    /**
     * Get the location of a stub.
     *
     * @param string $path
     * @return string
     */
    public static function path(string $path): string
    {
        return dirname(__DIR__, 2) . '/stubs/' . $path;
    }

    /**
     * Get the files that every stack shares, with the font they use.
     *
     * @param string $target
     * @param array<int, string> $names
     * @return array<string, string>
     */
    private function assets(string $target, array $names): array
    {
        $files = [];

        foreach ([...$names, 'inter-latin-wght-normal.woff2', 'inter-latin-ext-wght-normal.woff2', 'inter-license.txt'] as $name) {
            $files["{$target}/{$name}"] = $this->stub("assets/{$name}");
        }

        return $files;
    }

    /**
     * Get every file below a folder of stubs.
     *
     * @param string $source
     * @param string $target
     * @return array<string, string>
     */
    private function tree(string $source, string $target): array
    {
        $root = self::path($source);
        $files = [];

        /** @var SplFileInfo $file */
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)) as $file) {
            $path = str_replace('\\', '/', substr($file->getPathname(), strlen($root) + 1));
            $files[ltrim("{$target}/{$path}", '/')] = $this->stub("{$source}/{$path}");
        }

        ksort($files);

        return $files;
    }
}
