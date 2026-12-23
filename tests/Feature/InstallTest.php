<?php

namespace Doppar\Foyer\Tests\Feature;

use Doppar\Foyer\Stack;
use Doppar\Foyer\Support\Scaffold;
use Doppar\Foyer\Tests\Support\TestApp;
use Phaseolies\Launchers\PackageManifest;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class InstallTest extends TestCase
{
    private TestApp $app;

    protected function setUp(): void
    {
        $this->app = new TestApp();
    }

    protected function tearDown(): void
    {
        $this->app->delete();
    }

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
    public function test_a_new_application_works_right_after_the_installation(Stack $stack): void
    {
        $webRoutes = $this->app->read('runtime/routes/web.php');
        $install = $this->app->pool('auth:install', $stack->value, '--no-interaction');

        $this->assertSame(0, $install->getExitCode(), $install->getOutput());

        foreach (new Scaffold($stack)->files() as $path => $contents) {
            $this->assertSame($contents, $this->app->read($path), $path);
        }

        $this->assertSame($webRoutes, $this->app->read('runtime/routes/web.php'));

        $migrate = $this->app->pool('migrate');
        $this->assertStringContainsString('4 migrations executed', $migrate->getOutput());

        $routes = $this->app->pool('route:list')->getOutput();
        $this->assertStringContainsString('/logout', $routes);
        $this->assertStringContainsString('/verify-email/{user}/{expires}/{signature}', $routes);

        $tests = $this->app->run(dirname(__DIR__, 2) . '/vendor/phpunit/phpunit/phpunit', '--colors=never', '--fail-on-risky', '--fail-on-skipped', '--fail-on-warning', 'tests/Feature/Auth');
        $this->assertSame(0, $tests->getExitCode(), $tests->getOutput() . $tests->getErrorOutput());
    }

    #[DataProvider('stacks')]
    public function test_the_application_is_connected(Stack $stack): void
    {
        $this->app->pool('auth:install', $stack->value, '--verify-email', '--no-interaction');

        $gateway = $this->app->read('src/Http/Gateway.php');
        $env = $this->app->read('env.toml');

        $this->assertStringContainsString("\\{$stack->launcher()}::class", $this->app->read('runtime/config/app.php'));
        $this->assertStringContainsString('\Phaseolies\Middleware\AuthenticateSession::class', $gateway);
        $this->assertStringContainsString("'verified' => \\App\\Http\\Middleware\\EnsureEmailIsVerified::class", $gateway);
        $this->assertSame($stack->usesInertia(), str_contains($gateway, 'HandleFoyerRequests'));
        $this->assertStringContainsString("config('foyer.home')", $this->app->read('src/Http/Middleware/GuestMiddleware.php'));
        $this->assertStringContainsString('use HasAccount;', $this->app->read('src/Models/User.php'));
        $this->assertStringContainsString('SESSION_DRIVER = "database"', $env);
        $this->assertStringContainsString('FOYER_VERIFY_EMAIL = true', $env);
        $this->assertSame($stack->usesInertia(), is_file($this->app->path . '/package.json'));
        $this->assertSame($stack->usesInertia(), is_file($this->app->path . '/vite.config.js'));
    }

    public function test_a_discovered_launcher_is_not_listed(): void
    {
        if (!class_exists(PackageManifest::class)) {
            $this->markTestSkipped('This version of the framework has no package discovery.');
        }

        $this->app->write('vendor/composer/installed.json', (string) json_encode(['packages' => [
            ['name' => 'doppar/ripple', 'extra' => ['doppar' => ['launchers' => [Stack::Ripple->launcher()]]]],
        ]]));
        $config = $this->app->read('runtime/config/app.php');

        $this->assertSame(0, $this->app->pool('auth:install', 'ripple', '--no-interaction')->getExitCode());
        $this->assertSame($config, $this->app->read('runtime/config/app.php'));
        $this->assertStringContainsString('/login', $this->app->pool('route:list')->getOutput());
    }

    public function test_installing_again_changes_nothing(): void
    {
        $this->app->pool('auth:install', 'vue', '--verify-email', '--no-interaction');
        $before = $this->app->snapshot();

        $again = $this->app->pool('auth:install', 'vue', '--no-interaction');

        $this->assertSame(0, $again->getExitCode());
        $this->assertSame($before, $this->app->snapshot());
    }

    public function test_files_of_the_application_are_not_overwritten(): void
    {
        $this->app->write('src/Auth/Login.php', '<?php // mine');
        $before = $this->app->snapshot();

        $refused = $this->app->pool('auth:install', 'ripple', '--no-interaction');

        $this->assertSame(1, $refused->getExitCode());
        $this->assertStringContainsString('src/Auth/Login.php', $refused->getOutput());
        $this->assertSame($before, $this->app->snapshot());

        $this->assertSame(0, $this->app->pool('auth:install', 'ripple', '--force', '--no-interaction')->getExitCode());
        $this->assertStringContainsString('class Login', $this->app->read('src/Auth/Login.php'));
    }

    public function test_a_login_page_of_the_application_is_left_alone(): void
    {
        $this->app->write('runtime/routes/web.php', $this->app->read('runtime/routes/web.php') . "\n\\Phaseolies\\Support\\Facades\\Route::get('/login', fn () => 'mine');\n");
        $before = $this->app->snapshot();

        $refused = $this->app->pool('auth:install', 'react', '--no-interaction');

        $this->assertSame(1, $refused->getExitCode());
        $this->assertStringContainsString('/login', $refused->getOutput());
        $this->assertSame($before, $this->app->snapshot());
    }

    public function test_a_login_page_in_a_controller_is_left_alone(): void
    {
        $this->app->write('src/Http/Controllers/SignInController.php', "<?php\n\nnamespace App\\Http\\Controllers;\n\nuse Phaseolies\\Support\\Router\\Attributes\\Route;\n\nclass SignInController extends Controller\n{\n    #[Route('/login')]\n    public function show(): string\n    {\n        return 'mine';\n    }\n}\n");
        $before = $this->app->snapshot();

        $refused = $this->app->pool('auth:install', 'ripple', '--no-interaction');

        $this->assertSame(1, $refused->getExitCode());
        $this->assertSame($before, $this->app->snapshot());
    }

    public function test_the_kind_of_pages_has_to_be_known(): void
    {
        $before = $this->app->snapshot();

        $this->assertSame(1, $this->app->pool('auth:install', '--no-interaction')->getExitCode());
        $this->assertSame(1, $this->app->pool('auth:install', 'angular', '--no-interaction')->getExitCode());
        $this->assertSame($before, $this->app->snapshot());
    }

    public function test_changes_that_cannot_be_made_are_explained(): void
    {
        $this->app->write('src/Models/User.php', "<?php\n\nnamespace App\\Models;\n\nclass_alias(\\stdClass::class, 'App\\Models\\User');\n");

        $output = $this->app->pool('auth:install', 'ripple', '--no-interaction')->getOutput();

        $this->assertStringContainsString('App\Models\Concerns\HasAccount', $output);
    }
}
