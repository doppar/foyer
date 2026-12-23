<?php

namespace Doppar\Foyer\Tests\Support;

use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;
use Symfony\Component\Process\Process;

/**
 * A new application in a temporary folder, with the packages of this repository.
 */
final class TestApp
{
    public readonly string $path;

    /**
     * Create a new TestApp instance
     */
    public function __construct()
    {
        $this->path = sys_get_temp_dir() . '/foyer-app-' . bin2hex(random_bytes(6));

        foreach ($this->list(dirname(__DIR__) . '/Fixtures/app') as $name => $file) {
            $this->write($name, (string) file_get_contents($file));
        }

        foreach (['cache', 'sessions', 'views'] as $folder) {
            mkdir("{$this->path}/storage/framework/{$folder}", 0755, true);
        }

        mkdir("{$this->path}/storage/logs", 0755, true);
        touch("{$this->path}/schema/database.sqlite");

        $this->write('vendor/autoload.php', sprintf(
            "<?php\n\n\$loader = require %s;\n\$loader->addPsr4('App\\\\', dirname(__DIR__) . '/src/');\n\$loader->addPsr4('Tests\\\\', dirname(__DIR__) . '/tests/');\n\nreturn \$loader;\n",
            var_export(dirname(__DIR__, 2) . '/vendor/autoload.php', true),
        ));
        $this->write('env.toml', preg_replace(
            '/^APP_KEY.*$/m',
            'APP_KEY = "base64:' . base64_encode(random_bytes(32)) . '"',
            $this->read('env.toml.example'),
        ));
        $this->write('runtime/config/app.php', str_replace(
            'App\Launchers\AppLauncher::class,',
            "App\\Launchers\\AppLauncher::class,\n        \\Doppar\\Foyer\\FoyerLauncher::class,",
            $this->read('runtime/config/app.php'),
        ));
    }

    /**
     * Run a console command
     *
     * @param string ...$arguments
     * @return Process
     */
    public function pool(string ...$arguments): Process
    {
        return $this->run('pool', ...$arguments);
    }

    /**
     * Run a PHP file
     *
     * @param string ...$arguments
     * @return Process
     */
    public function run(string ...$arguments): Process
    {
        $process = new Process([PHP_BINARY, ...$arguments], $this->path);
        $process->setTimeout(120);
        $process->run();

        return $process;
    }

    /**
     * Read a file
     *
     * @param string $name
     * @return string
     */
    public function read(string $name): string
    {
        return (string) file_get_contents("{$this->path}/{$name}");
    }

    /**
     * Write a file
     *
     * @param string $name
     * @param string $contents
     * @return void
     */
    public function write(string $name, string $contents): void
    {
        if (!is_dir(dirname("{$this->path}/{$name}"))) {
            mkdir(dirname("{$this->path}/{$name}"), 0755, true);
        }

        file_put_contents("{$this->path}/{$name}", $contents);
    }

    /**
     * Get a hash of every file, except those that change with every command
     *
     * @return array<string, string>
     */
    public function snapshot(): array
    {
        $files = array_filter($this->list($this->path), static fn (string $name): bool => !str_starts_with($name, 'storage/'), ARRAY_FILTER_USE_KEY);

        return array_map(static fn (string $file): string => (string) md5_file($file), $files);
    }

    /**
     * Delete the application
     *
     * @return void
     */
    public function delete(): void
    {
        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($this->path, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST,
        );

        /** @var SplFileInfo $file */
        foreach ($files as $file) {
            $file->isDir() && !$file->isLink() ? rmdir($file->getPathname()) : unlink($file->getPathname());
        }

        rmdir($this->path);
    }

    /**
     * List the files in a folder, by their path in it
     *
     * @param string $folder
     * @return array<string, string>
     */
    private function list(string $folder): array
    {
        $files = [];

        /** @var SplFileInfo $file */
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($folder, FilesystemIterator::SKIP_DOTS)) as $file) {
            $files[str_replace('\\', '/', substr($file->getPathname(), strlen($folder) + 1))] = $file->getPathname();
        }

        ksort($files);

        return $files;
    }
}
