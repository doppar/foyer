<?php

namespace Doppar\Foyer\Console;

use Closure;
use Doppar\Foyer\Stack;
use Doppar\Foyer\Support\Patcher;
use Doppar\Foyer\Support\Scaffold;
use Phaseolies\Console\Schedule\Command;
use Phaseolies\Console\Support\InteractsWithFrontendScaffoldState;
use Phaseolies\Launchers\PackageManifest;
use Phaseolies\Middleware\AuthenticateSession;
use Phaseolies\Support\Router;
use ReflectionProperty;
use Symfony\Component\Process\Process;

class InstallCommand extends Command
{
    use InteractsWithFrontendScaffoldState;

    /**
     * @var string
     */
    protected $name = 'auth:install {stack? : ripple, react, vue or svelte} {--verify-email : Ask people to confirm their email address} {--force : Overwrite existing files}';

    /**
     * @var string
     */
    protected $description = 'Add login, registration, two-factor authentication and an account dashboard';

    /**
     * What is left for the developer to do.
     *
     * @var array<int, string>
     */
    private array $steps = [];

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(): int
    {
        return $this->executeWithTiming(function (): int {
            $stack = $this->stack();

            if ($stack === null) {
                return Command::FAILURE;
            }

            $scaffold = new Scaffold($stack);
            $files = $scaffold->files();

            if (!$this->option('force') && !$this->isFree($files)) {
                return Command::FAILURE;
            }

            $verifyEmail = $this->option('verify-email') ?: ($this->isInteractive()
                ? $this->confirm('Should people confirm their email address?', false)
                : null);

            if (!class_exists($stack->launcher())) {
                $this->line("<fg=yellow>Installing {$stack->package()}...</>");

                if (!$this->runComposer(['require', $stack->package()])) {
                    $this->displayError("{$stack->package()} could not be installed, so nothing was changed.");

                    return Command::FAILURE;
                }
            }

            $this->writeFiles($files);
            $this->writeMigrations($scaffold);
            $this->connect($stack, $verifyEmail);

            if ($stack->usesInertia()) {
                $this->setUpVite($stack, $scaffold);
            }

            $this->finish($stack);

            return Command::SUCCESS;
        });
    }

    /**
     * Find out which kind of pages to add.
     *
     * @return Stack|null
     */
    private function stack(): ?Stack
    {
        $name = $this->argument('stack');

        if ($name === null && !$this->isInteractive()) {
            $this->displayError('Say which pages you want: php pool auth:install ripple, react, vue or svelte.');

            return null;
        }

        if ($name === null) {
            $name = $this->choice('What should the pages be built with?', ['Ripple', 'Inertia'], 0);

            if ($name === 'Inertia') {
                $name = $this->choice('Which frontend framework do you want to use?', ['React', 'Vue', 'Svelte'], 0);
            }
        }

        $stack = Stack::tryFrom(strtolower((string) $name));

        if ($stack === null) {
            $this->displayError("There are no pages for [{$name}]. Choose ripple, react, vue or svelte.");
        }

        return $stack;
    }

    /**
     * Determine if the application has no files or login page of its own that are in the way.
     *
     * @param array<string, string> $files
     * @return bool
     */
    private function isFree(array $files): bool
    {
        $taken = array_keys(array_filter(
            $files,
            static fn (string $contents, string $path): bool => is_file(base_path($path)) && file_get_contents(base_path($path)) !== $contents,
            ARRAY_FILTER_USE_BOTH,
        ));

        if ($taken !== []) {
            $this->displayError('Nothing was changed, because these files already exist:');
            array_map(fn (string $path) => $this->line("  {$path}"), $taken);
            $this->line('Move them away, or run the command with --force to overwrite them.');

            return false;
        }

        if (!is_file(base_path('runtime/config/foyer.php')) && $this->hasLoginPage()) {
            $this->displayError('Nothing was changed, because the application already has a page at /login.');
            $this->line('Remove its routes, or run the command with --force and remove them afterwards.');

            return false;
        }

        return true;
    }

    /**
     * Determine if a route already answers /login.
     *
     * @return bool
     */
    private function hasLoginPage(): bool
    {
        $routes = (new ReflectionProperty(Router::class, 'routes'))->getValue();

        return isset($routes['GET']['/login']);
    }

    /**
     * Write the files of the stack.
     *
     * @param array<string, string> $files
     * @return void
     */
    private function writeFiles(array $files): void
    {
        $files = array_filter(
            $files,
            static fn (string $contents, string $path): bool => !is_file(base_path($path)) || file_get_contents(base_path($path)) !== $contents,
            ARRAY_FILTER_USE_BOTH,
        );

        foreach ($files as $path => $contents) {
            $this->write($path, $contents);
        }

        $this->line('  <fg=green>Wrote</> <fg=white>' . count($files) . ' files</>');
    }

    /**
     * Write the migrations that the application does not have yet.
     *
     * @param Scaffold $scaffold
     * @return void
     */
    private function writeMigrations(Scaffold $scaffold): void
    {
        $directory = 'schema/migrations';

        // Sorted by name, they have to run after the migration that creates the users.
        foreach (array_keys($scaffold->migrations()) as $index => $name) {
            if ((glob(base_path("{$directory}/*_{$name}.php")) ?: []) === []) {
                $path = "{$directory}/" . date('Y_m_d_His', time() + $index) . "_{$name}.php";
                $this->write($path, $scaffold->migrations()[$name]);
                $this->line("  <fg=green>Wrote</> <fg=white>{$path}</>");
            }
        }

        if ((glob(base_path("{$directory}/*_create_sessions_table.php")) ?: []) === [] && !$this->pool(['session:table'])) {
            $this->steps[] = 'Create the table for the sessions with `php pool session:table`.';
        }
    }

    /**
     * Connect the files with the application.
     *
     * @param Stack $stack
     * @param bool|null $verifyEmail
     * @return void
     */
    private function connect(Stack $stack, ?bool $verifyEmail): void
    {
        if (!$this->discovers($stack->launcher())) {
            $this->patch(
                'runtime/config/app.php',
                fn (string $contents): ?string => Patcher::launcher($contents, $stack->launcher()),
                "Add \\{$stack->launcher()}::class to the \"launchers\" in runtime/config/app.php.",
            );
        }

        $this->patch(
            'src/Http/Gateway.php',
            fn (string $contents): ?string => Patcher::webMiddleware($contents, AuthenticateSession::class),
            'Add \\' . AuthenticateSession::class . '::class to the end of the "web" group in src/Http/Gateway.php.',
        );
        $this->alias('verified', 'App\Http\Middleware\EnsureEmailIsVerified');

        if ($stack->usesInertia()) {
            $this->alias('foyer', 'App\Http\Middleware\HandleFoyerRequests');
        }

        $this->patch(
            'src/Http/Middleware/GuestMiddleware.php',
            Patcher::guestRedirect(...),
            "Redirect to config('foyer.home') in src/Http/Middleware/GuestMiddleware.php.",
        );
        $this->patch(
            'src/Models/User.php',
            Patcher::userModel(...),
            'Use the trait App\Models\Concerns\HasAccount in src/Models/User.php.',
        );

        $env = static function (string $contents) use ($verifyEmail): string {
            $contents = Patcher::env($contents, 'SESSION_DRIVER', '"database"');

            return $verifyEmail === null && str_contains($contents, 'FOYER_VERIFY_EMAIL')
                ? $contents
                : Patcher::env($contents, 'FOYER_VERIFY_EMAIL', $verifyEmail ? 'true' : 'false');
        };

        $this->patch('env.toml', $env, 'Set SESSION_DRIVER = "database" in env.toml.');

        if (is_file(base_path('env.toml.example'))) {
            $this->patch('env.toml.example', $env, '');
        }
    }

    /**
     * Determine if the framework loads a launcher without it being listed.
     *
     * @param string $launcher
     * @return bool
     */
    private function discovers(string $launcher): bool
    {
        // Package discovery is newer than the oldest framework version Foyer supports.
        return class_exists(PackageManifest::class) && (new PackageManifest(base_path()))->discovers($launcher);
    }

    /**
     * Name a middleware for the routes.
     *
     * @param string $alias
     * @param string $middleware
     * @return void
     */
    private function alias(string $alias, string $middleware): void
    {
        $this->patch(
            'src/Http/Gateway.php',
            fn (string $contents): ?string => Patcher::middlewareAlias($contents, $alias, $middleware),
            "Add '{$alias}' => \\{$middleware}::class to the \"web\" route middleware in src/Http/Gateway.php.",
        );
    }

    /**
     * Let Vite build the pages.
     *
     * @param Stack $stack
     * @param Scaffold $scaffold
     * @return void
     */
    private function setUpVite(Stack $stack, Scaffold $scaffold): void
    {
        if (!is_file(base_path('package.json'))) {
            $this->write('package.json', "{\n    \"private\": true,\n    \"type\": \"module\"\n}\n");
        }

        $this->patch(
            'package.json',
            fn (string $contents): ?string => Patcher::packageJson($contents, $stack),
            'Add these npm packages: ' . implode(', ', array_keys(array_merge(...array_values($stack->npmPackages())))) . '.',
        );

        $config = array_find(['vite.config.js', 'vite.config.ts', 'vite.config.mjs'], static fn (string $name): bool => is_file(base_path($name)));

        if ($config === null) {
            $plugin = $stack->vitePlugin();
            $this->write('vite.config.js', strtr($scaffold->stub('vite/vite.config.js'), ['{{ import }}' => $plugin['import'], '{{ call }}' => $plugin['call']]));
            $this->line('  <fg=green>Wrote</> <fg=white>vite.config.js</>');

            return;
        }

        $this->patch(
            $config,
            fn (string $contents): ?string => Patcher::viteConfig($contents, $stack),
            "Add '{$stack->entry()}' to build.rollupOptions.input and {$stack->vitePlugin()['call']} to the plugins in {$config}.",
        );
    }

    /**
     * Run what has to run after the files are there, and tell what is left.
     *
     * @param Stack $stack
     * @return void
     */
    private function finish(Stack $stack): void
    {
        $this->pool(['config:clear']);
        $this->pool(['route:clear']);

        if (!$this->isInteractive() || !$this->confirm('Do you want to run the migrations now?', true) || !$this->pool(['migrate'], true)) {
            $this->steps[] = 'Run the migrations: php pool migrate';
        }

        if ($stack->usesInertia()) {
            if (!$this->isInteractive() || !$this->confirm('Do you want to install the npm packages and build the pages now?', true) || !$this->build()) {
                $this->steps[] = 'Build the pages: npm install && npm run build';
            }
        }

        $this->displaySuccess("Foyer is installed with {$stack->label()}.");

        foreach ($this->steps as $step) {
            $this->displayWarning($step);
        }

        $this->line('<fg=cyan>Try it</>    : <fg=white>php pool server:start</>, then open <fg=white>/register</>');
        $this->line('<fg=cyan>Settings</>  : <fg=white>runtime/config/foyer.php</>');
        $this->line('<fg=cyan>Email</>     : <fg=white>set MAIL_* in env.toml, and APP_URL to the address of the application, with its port. While APP_ENV is local, links that cannot be sent are written to the log.</>');
    }

    /**
     * Install the npm packages and build the pages.
     *
     * @return bool
     */
    private function build(): bool
    {
        $manager = array_find(
            ['pnpm-lock.yaml' => 'pnpm', 'yarn.lock' => 'yarn'],
            static fn (string $manager, string $lock): bool => is_file(base_path($lock)),
        ) ?? 'npm';

        return $this->process([$manager, 'install'], true) && $this->process([$manager, 'run', 'build'], true);
    }

    /**
     * Change a file of the application, or remember what to change by hand.
     *
     * @param string $path
     * @param Closure(string): ?string $patch
     * @param string $step
     * @return void
     */
    private function patch(string $path, Closure $patch, string $step): void
    {
        $contents = is_file(base_path($path)) ? (string) file_get_contents(base_path($path)) : null;
        $patched = $contents === null ? null : $patch($contents);

        if ($patched === null) {
            $this->steps[] = $step;
        } elseif ($patched !== $contents) {
            $this->write($path, $patched);
            $this->line("  <fg=green>Updated</> <fg=white>{$path}</>");
        }
    }

    /**
     * Write a file of the application.
     *
     * @param string $path
     * @param string $contents
     * @return void
     */
    private function write(string $path, string $contents): void
    {
        $directory = dirname(base_path($path));

        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        file_put_contents(base_path($path), $contents);
    }

    /**
     * Run a console command in a process that loads the changed files.
     *
     * @param array<int, string> $arguments
     * @param bool $show
     * @return bool
     */
    private function pool(array $arguments, bool $show = false): bool
    {
        return $this->process([PHP_BINARY, base_path('pool'), ...$arguments], $show);
    }

    /**
     * Run a program in the application.
     *
     * @param array<int, string> $command
     * @param bool $show
     * @return bool
     */
    private function process(array $command, bool $show = false): bool
    {
        $process = new Process($command, base_path());
        $process->setTimeout(600);
        $process->run($show ? static function (string $type, string $buffer): void {
            echo $buffer;
        } : null);

        return $process->isSuccessful();
    }
}
