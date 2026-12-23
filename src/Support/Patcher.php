<?php

namespace Doppar\Foyer\Support;

use Doppar\Foyer\Stack;
use stdClass;

class Patcher
{
    /**
     * Register a launcher in runtime/config/app.php.
     *
     * @param string $contents
     * @param string $launcher
     * @return string|null
     */
    public static function launcher(string $contents, string $launcher): ?string
    {
        return self::hasClass($contents, $launcher)
            ? $contents
            : self::append($contents, '[\'"]launchers[\'"]\s*=>\s*\[', "\\{$launcher}::class");
    }

    /**
     * Add a middleware to the "web" group of the gateway.
     *
     * @param string $contents
     * @param string $middleware
     * @return string|null
     */
    public static function webMiddleware(string $contents, string $middleware): ?string
    {
        return self::hasClass($contents, $middleware)
            ? $contents
            : self::append($contents, '\$middlewareGroups\s*=\s*\[\s*[\'"]web[\'"]\s*=>\s*\[', "\\{$middleware}::class");
    }

    /**
     * Name a middleware for the routes of the "web" group.
     *
     * @param string $contents
     * @param string $alias
     * @param string $middleware
     * @return string|null
     */
    public static function middlewareAlias(string $contents, string $alias, string $middleware): ?string
    {
        return self::hasClass($contents, $middleware)
            ? $contents
            : self::append($contents, '\$routeMiddleware\s*=\s*\[\s*[\'"]web[\'"]\s*=>\s*\[', "'{$alias}' => \\{$middleware}::class");
    }

    /**
     * Send logged-in visitors of the login page to the configured home page.
     *
     * @param string $contents
     * @return string|null
     */
    public static function guestRedirect(string $contents): ?string
    {
        if (str_contains($contents, "config('foyer.home')")) {
            return $contents;
        }

        $patched = preg_replace('/redirect\(\s*([\'"])\/home\1\s*\)/', "redirect((string) config('foyer.home'))", $contents, -1, $count);

        return $count > 0 ? $patched : null;
    }

    /**
     * Add the account trait to the user model.
     *
     * @param string $contents
     * @return string|null
     */
    public static function userModel(string $contents): ?string
    {
        if (preg_match('/^\s*use\s+[^;]*\bHasAccount\b/m', $contents)) {
            return $contents;
        }

        $patched = preg_replace(
            '/^((?:(?:final|readonly)\s+)*class\s+User\b[^{]*\{)[ \t]*(\R)/m',
            "$1$2    use HasAccount;$2$2",
            $contents,
            1,
            $count,
        );

        if ($count !== 1) {
            return null;
        }

        $patched = preg_replace('/^(namespace\s+App\\\\Models;\R\s*)/m', "$1use App\\Models\\Concerns\\HasAccount;\n", (string) $patched, 1, $count);

        return $count === 1 ? $patched : null;
    }

    /**
     * Load the routes of Foyer from the web routes.
     *
     * @param string $contents
     * @return string|null
     */
    public static function routes(string $contents): ?string
    {
        if (str_contains($contents, '/foyer.php')) {
            return $contents;
        }

        return str_starts_with(ltrim($contents), '<?php') && !str_contains($contents, '?>')
            ? rtrim($contents) . "\n\nrequire __DIR__ . '/foyer.php';\n"
            : null;
    }

    /**
     * Set a value in env.toml, above any table.
     *
     * @param string $contents
     * @param string $key
     * @param string $value
     * @return string
     */
    public static function env(string $contents, string $key, string $value): string
    {
        $line = "{$key} = {$value}";
        $table = preg_match('/^\s*\[/m', $contents, $match, PREG_OFFSET_CAPTURE) ? (int) $match[0][1] : strlen($contents);
        $top = substr($contents, 0, $table);
        $rest = substr($contents, $table);

        $replaced = preg_replace_callback('/^' . preg_quote($key, '/') . '[ \t]*=.*$/m', static fn (): string => $line, $top, 1, $count);

        if ($count === 1) {
            return $replaced . $rest;
        }

        return rtrim($top) . "\n\n{$line}\n" . ($rest === '' ? '' : "\n" . ltrim($rest));
    }

    /**
     * Add the npm packages of a stack to package.json, keeping the versions that are there.
     *
     * @param string $contents
     * @param Stack $stack
     * @return string|null
     */
    public static function packageJson(string $contents, Stack $stack): ?string
    {
        $package = json_decode($contents);

        if (!$package instanceof stdClass) {
            return null;
        }

        $present = (array) ($package->dependencies ?? []) + (array) ($package->devDependencies ?? []);

        foreach ($stack->npmPackages() as $group => $packages) {
            $missing = array_diff_key($packages, $present);

            if ($missing !== []) {
                $all = (array) ($package->{$group} ?? []) + $missing;
                ksort($all);
                $package->{$group} = (object) $all;
            }
        }

        $package->scripts = (object) ((array) ($package->scripts ?? []) + ['dev' => 'vite', 'build' => 'vite build']);

        return json_encode($package, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "\n";
    }

    /**
     * Build the pages of a stack with the Vite config the application has.
     *
     * @param string $contents
     * @param Stack $stack
     * @return string|null
     */
    public static function viteConfig(string $contents, Stack $stack): ?string
    {
        if (!str_contains($contents, $stack->entry())) {
            $contents = preg_replace('/(\binput\s*:\s*\[\s*)/', "$1'{$stack->entry()}', ", $contents, 1, $count);

            if ($count !== 1) {
                return null;
            }
        }

        $plugin = $stack->vitePlugin();

        if (str_contains((string) $contents, $plugin['package'])) {
            return $contents;
        }

        $contents = preg_replace('/^([ \t]*)plugins\s*:\s*\[/m', "$0\n$1    {$plugin['call']},", (string) $contents, 1, $count);

        if ($count !== 1) {
            return null;
        }

        $contents = preg_replace('/^(import\s.*from\s+[\'"]vite[\'"];?)$/m', "$1\n{$plugin['import']}", (string) $contents, 1, $count);

        return $count === 1 ? $contents : null;
    }

    /**
     * Determine if a class is named in the code, not only in a comment.
     *
     * @param string $contents
     * @param string $class
     * @return bool
     */
    private static function hasClass(string $contents, string $class): bool
    {
        $short = substr((string) strrchr("\\{$class}", '\\'), 1);

        foreach (token_get_all($contents) as $token) {
            if (is_array($token) && in_array($token[0], [T_STRING, T_NAME_QUALIFIED, T_NAME_FULLY_QUALIFIED], true) && substr((string) strrchr("\\{$token[1]}", '\\'), 1) === $short) {
                return true;
            }
        }

        return false;
    }

    /**
     * Add an entry to the end of the PHP array that a pattern opens.
     *
     * @param string $contents
     * @param string $opening
     * @param string $entry
     * @return string|null
     */
    private static function append(string $contents, string $opening, string $entry): ?string
    {
        if (!preg_match('/' . $opening . '/', $contents, $match, PREG_OFFSET_CAPTURE)) {
            return null;
        }

        $start = (int) $match[0][1] + strlen($match[0][0]);
        $offset = $start;
        $depth = 1;
        $lastEnd = null;
        $last = null;

        foreach (array_slice(token_get_all('<?php ' . substr($contents, $start)), 1) as $token) {
            $text = is_array($token) ? $token[1] : $token;

            if (in_array($text, ['[', '(', '{'], true)) {
                $depth++;
            } elseif (in_array($text, [']', ')', '}'], true) && --$depth === 0) {
                break;
            }

            $offset += strlen($text);

            if (!is_array($token) || !in_array($token[0], [T_WHITESPACE, T_COMMENT, T_DOC_COMMENT], true)) {
                $lastEnd = $offset;
                $last = $text;
            }
        }

        if ($depth !== 0) {
            return null;
        }

        $body = substr($contents, $start, $offset - $start);

        if ($lastEnd !== null && $last !== ',') {
            $body = substr($contents, $start, $lastEnd - $start) . ',' . substr($contents, $lastEnd, $offset - $lastEnd);
        }

        $lineStart = strrpos(substr($contents, 0, $start), "\n");
        $indent = str_repeat(' ', strspn(substr($contents, $lineStart === false ? 0 : $lineStart + 1), ' '));

        return substr($contents, 0, $start) . rtrim($body) . "\n{$indent}    {$entry},\n{$indent}" . substr($contents, $offset);
    }
}
