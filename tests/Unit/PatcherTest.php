<?php

namespace Doppar\Foyer\Tests\Unit;

use Doppar\Foyer\Stack;
use Doppar\Foyer\Support\Patcher;
use Doppar\Foyer\Support\Scaffold;
use PHPUnit\Framework\TestCase;

class PatcherTest extends TestCase
{
    public function test_a_launcher_is_added_to_the_end_of_the_list_once(): void
    {
        $config = "<?php\n\nreturn [\n    'launchers' => [\n        // Doppar\\Ripple\\RippleLauncher::class\n        \\App\\A::class\n    ],\n    'x' => [1],\n];\n";
        $patched = Patcher::launcher($config, 'Doppar\Ripple\RippleLauncher');

        $this->assertSame(
            "<?php\n\nreturn [\n    'launchers' => [\n        // Doppar\\Ripple\\RippleLauncher::class\n        \\App\\A::class,\n        \\Doppar\\Ripple\\RippleLauncher::class,\n    ],\n    'x' => [1],\n];\n",
            $patched,
        );
        $this->assertSame($patched, Patcher::launcher((string) $patched, 'Doppar\Ripple\RippleLauncher'));
        $this->assertNull(Patcher::launcher('<?php return [];', 'Doppar\Ripple\RippleLauncher'));
    }

    public function test_middleware_goes_into_the_web_lists(): void
    {
        $gateway = "<?php\nclass Gateway {\n    public array \$middlewareGroups = [\n        'web' => [\n            A::class,\n        ],\n        'api' => [],\n    ];\n    public array \$routeMiddleware = [\n        'web' => [\n            'auth' => B::class,\n        ],\n        'api' => [],\n    ];\n}\n";
        $patched = (string) Patcher::webMiddleware($gateway, 'My\Middleware');
        $patched = (string) Patcher::middlewareAlias($patched, 'verified', 'My\Verified');

        $this->assertStringContainsString("            A::class,\n            \\My\\Middleware::class,\n        ],\n        'api'", $patched);
        $this->assertStringContainsString("            'auth' => B::class,\n            'verified' => \\My\\Verified::class,\n        ],\n        'api'", $patched);
        $this->assertNull(Patcher::webMiddleware('<?php class Gateway {}', 'My\Middleware'));
    }

    public function test_the_user_model_gets_the_trait_once(): void
    {
        $model = "<?php\n\nnamespace App\\Models;\n\nuse X\\Authable;\n\nclass User extends Authable\n{\n    protected \$table = 'users';\n}\n";
        $patched = Patcher::userModel($model);

        $this->assertSame(
            "<?php\n\nnamespace App\\Models;\n\nuse App\\Models\\Concerns\\HasAccount;\nuse X\\Authable;\n\nclass User extends Authable\n{\n    use HasAccount;\n\n    protected \$table = 'users';\n}\n",
            $patched,
        );
        $this->assertSame($patched, Patcher::userModel((string) $patched));
        $this->assertNull(Patcher::userModel('<?php class Person {}'));
    }

    public function test_a_guest_page_leads_to_the_home_page_of_the_settings(): void
    {
        $this->assertSame("return redirect((string) config('foyer.home'));", Patcher::guestRedirect("return redirect('/home');"));
        $this->assertNull(Patcher::guestRedirect("return redirect('/elsewhere');"));
    }

    public function test_the_routes_are_loaded_once(): void
    {
        $patched = Patcher::routes("<?php\n\nRoute::get('/', fn () => 1);\n");

        $this->assertStringEndsWith("\n\nrequire __DIR__ . '/foyer.php';\n", (string) $patched);
        $this->assertSame($patched, Patcher::routes((string) $patched));
        $this->assertNull(Patcher::routes("<?php ?>\n<p>text</p>"));
    }

    public function test_a_setting_stays_above_the_first_table(): void
    {
        $this->assertSame("A = 1\n\nB = \"\$1\"\n\n[table]\nB = 2\n", Patcher::env("A = 1\n\n[table]\nB = 2\n", 'B', '"$1"'));
        $this->assertSame("A = 2\nB = 1\n", Patcher::env("A = 1\nB = 1\n", 'A', '2'));
        $this->assertSame("# A = 1\nAA = 1\n\nA = 2\n", Patcher::env("# A = 1\nAA = 1\n", 'A', '2'));
    }

    public function test_npm_packages_keep_the_versions_that_are_there(): void
    {
        $patched = json_decode((string) Patcher::packageJson('{"name":"x","dependencies":{"vue":"^3.2.0"},"scripts":{"dev":"other"},"overrides":{}}', Stack::Vue));

        $this->assertSame('^3.2.0', $patched->dependencies->vue);
        $this->assertObjectHasProperty('@inertiajs/vue3', $patched->dependencies);
        $this->assertObjectHasProperty('vite', $patched->devDependencies);
        $this->assertSame('other', $patched->scripts->dev);
        $this->assertSame('vite build', $patched->scripts->build);
        $this->assertEquals(new \stdClass(), $patched->overrides);
        $this->assertNull(Patcher::packageJson('not json', Stack::Vue));
    }

    public function test_a_vite_config_builds_the_pages_too(): void
    {
        $config = "import { defineConfig } from 'vite';\n\nexport default defineConfig({\n    plugins: [\n        tailwind(),\n    ],\n    build: { rollupOptions: { input: ['templates/client/js/app.js'] } },\n});\n";
        $patched = (string) Patcher::viteConfig($config, Stack::Svelte);

        $this->assertStringContainsString("import { defineConfig } from 'vite';\nimport { svelte } from '@sveltejs/vite-plugin-svelte';\n", $patched);
        $this->assertStringContainsString("plugins: [\n        svelte(),\n        tailwind(),", $patched);
        $this->assertStringContainsString("input: ['templates/client/foyer/main.ts', 'templates/client/js/app.js']", $patched);
        $this->assertSame($patched, Patcher::viteConfig($patched, Stack::Svelte));
        $this->assertNull(Patcher::viteConfig('export default {};', Stack::Svelte));
    }

    public function test_the_vite_config_for_new_applications_builds_the_pages(): void
    {
        foreach ([Stack::React, Stack::Vue, Stack::Svelte] as $stack) {
            $this->assertStringContainsString("'{$stack->entry()}'", new Scaffold($stack)->stub('vite/vite.config.js'));
        }
    }
}
