<?php

namespace Doppar\Foyer\Tests\Unit;

use Doppar\Foyer\Stack;
use Doppar\Foyer\Support\Scaffold;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ScaffoldTest extends TestCase
{
    /**
     * @return iterable<string, array{Stack}>
     */
    public static function stacks(): iterable
    {
        foreach (Stack::cases() as $stack) {
            yield $stack->value => [$stack];
        }
    }

    #[DataProvider('stacks')]
    public function test_every_file_has_contents_without_placeholders(Stack $stack): void
    {
        $files = new Scaffold($stack)->files();

        $this->assertArrayHasKey('src/Auth/Login.php', $files);

        foreach ($files as $path => $contents) {
            $this->assertNotSame('', $contents, $path);
            $this->assertDoesNotMatchRegularExpression('/\{\{ (entry|import|call) \}\}/', $contents, $path);
        }
    }

    #[DataProvider('stacks')]
    public function test_every_php_file_can_be_parsed(Stack $stack): void
    {
        $scaffold = new Scaffold($stack);

        foreach ([...$scaffold->files(), ...$scaffold->migrations()] as $path => $contents) {
            if (str_starts_with($contents, '<?php')) {
                $this->assertNotEmpty(token_get_all($contents, TOKEN_PARSE), $path);
            }
        }
    }

    #[DataProvider('stacks')]
    public function test_every_icon_exists(Stack $stack): void
    {
        $scaffold = new Scaffold($stack);
        $icons = json_decode($scaffold->stub('assets/icons.json'), true);
        $code = implode("\n", array_filter($scaffold->files(), static fn (string $path): bool => !str_ends_with($path, '.woff2'), ARRAY_FILTER_USE_KEY));

        preg_match_all('/(?:<Icon name=|(?<!:)\bicon=|Icon::svg\(|\'icon\' => )["\']([a-z-]+)["\']/', $code, $names);

        $this->assertNotEmpty($names[1]);
        $this->assertSame([], array_values(array_diff($names[1], array_keys($icons))));
    }

    #[DataProvider('stacks')]
    public function test_every_page_of_the_controllers_exists(Stack $stack): void
    {
        if (!$stack->usesInertia()) {
            $this->assertArrayHasKey('templates/views/foyer/auth/login.odo.php', new Scaffold($stack)->files());

            return;
        }

        $files = new Scaffold($stack)->files();
        $extension = ['react' => 'tsx', 'vue' => 'vue', 'svelte' => 'svelte'][$stack->value];

        preg_match_all('/[\'"]((?:auth|account)\/[a-z-]+)[\'"]/', implode("\n", array_filter($files, static fn (string $path): bool => str_starts_with($path, 'src/Http/Controllers/'), ARRAY_FILTER_USE_KEY)), $pages);

        $this->assertCount(9, array_unique($pages[1]));

        foreach (array_unique($pages[1]) as $page) {
            $this->assertArrayHasKey("templates/client/foyer/pages/{$page}.{$extension}", $files);
        }
    }

    public function test_the_entry_file_is_the_one_vite_builds(): void
    {
        foreach ([Stack::React, Stack::Vue, Stack::Svelte] as $stack) {
            $files = new Scaffold($stack)->files();

            $this->assertArrayHasKey($stack->entry(), $files);
            $this->assertStringContainsString("#vite('{$stack->entry()}')", $files['templates/views/foyer.odo.php']);
        }
    }
}
