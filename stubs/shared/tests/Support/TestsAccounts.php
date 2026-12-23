<?php

namespace Tests\Support;

use App\Auth\InvalidInput;
use App\Models\User;
use Closure;
use Phaseolies\Cache\CacheStore;
use Phaseolies\Cache\RateLimiter;
use Phaseolies\Support\Facades\Config;
use Phaseolies\Support\Facades\DB;
use Phaseolies\Support\Facades\Hash;
use Phaseolies\Support\Mail\Contracts\MailInterface;
use Phaseolies\Support\Mail\MailService;
use RuntimeException;
use Symfony\Component\Cache\Adapter\ArrayAdapter;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;

/**
 * Runs a test with its own database, cache and mailbox, never with those of the application.
 */
trait TestsAccounts
{
    private const PASSWORD = 'correct horse';

    private string $databaseFile;

    private string $usualConnection;

    private object $mailbox;

    /**
     * Set up the test environment
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();

        $_ENV['APP_KEY'] ??= 'base64:' . base64_encode(random_bytes(32));
        $this->useScratchDatabase();

        $this->mailbox = new class extends AbstractTransport {
            /** @var array<int, string> */
            public array $messages = [];

            protected function doSend(SentMessage $message): void
            {
                $this->messages[] = quoted_printable_decode($message->toString());
            }

            public function __toString(): string
            {
                return 'mailbox://';
            }
        };

        app()->instance(RateLimiter::class, new RateLimiter(new CacheStore(new ArrayAdapter())));
        app()->instance(MailInterface::class, (new MailService())->driver($this->mailbox));

        $this->configure(['registration' => true, 'verify_email' => false]);
        $this->forgetVisitor();
    }

    /**
     * Clean up the test environment
     *
     * @return void
     */
    protected function tearDown(): void
    {
        $this->forgetVisitor();

        DB::disconnect('foyer_tests');
        Config::set('database.default', $this->usualConnection);
        @unlink($this->databaseFile);

        parent::tearDown();
    }

    /**
     * Change settings of Foyer
     *
     * @param array<string, mixed> $settings
     * @return void
     */
    protected function configure(array $settings): void
    {
        foreach ($settings as $name => $value) {
            Config::set("foyer.{$name}", $value);
        }
    }

    /**
     * Create a user
     *
     * @param string $email
     * @return User
     */
    protected function createUser(string $email = 'sam@example.com'): User
    {
        return User::create(['name' => 'Sam Jones', 'email' => $email, 'password' => Hash::make(self::PASSWORD)]);
    }

    /**
     * Continue as a new visitor
     *
     * @return void
     */
    protected function forgetVisitor(): void
    {
        app('auth')->forgetActors();
        session()->flush();
    }

    /**
     * Get the messages by which an action refuses its input
     *
     * @param Closure $action
     * @return array<string, array<int, string>>
     */
    protected function errorsOf(Closure $action): array
    {
        try {
            $action();
        } catch (InvalidInput $exception) {
            return $exception->messages();
        }

        return [];
    }

    /**
     * Run an action with the work it leaves for after the response
     *
     * @param Closure $action
     * @return mixed
     */
    protected function request(Closure $action): mixed
    {
        return app()->runInDeferScope($action);
    }

    /**
     * Get the path of the link in the last email
     *
     * @param string $start
     * @return string
     */
    protected function mailedPath(string $start): string
    {
        $found = preg_match_all('#https?://[^\s"/]+(' . preg_quote($start, '#') . '[^\s"<]*)#', (string) end($this->mailbox->messages), $links);

        return $found > 0 ? $links[1][0] : '';
    }

    /**
     * Point the application at an empty database with its tables
     *
     * @return void
     */
    private function useScratchDatabase(): void
    {
        $this->databaseFile = (string) tempnam(sys_get_temp_dir(), 'foyer-test-');
        $this->usualConnection = (string) config('database.default');

        Config::set('database.connections.foyer_tests', [
            ...(array) config('database.connections.sqlite'),
            'driver' => 'sqlite',
            'database' => $this->databaseFile,
        ]);
        Config::set('database.default', 'foyer_tests');

        $open = (array) DB::query('PRAGMA database_list')->first();

        if (realpath((string) ($open['file'] ?? '')) !== realpath($this->databaseFile)) {
            Config::set('database.default', $this->usualConnection);

            throw new RuntimeException('The tests must not run against the database of the application.');
        }

        foreach (['create_users_table', 'add_account_columns_to_users_table', 'create_password_resets_table', 'create_sessions_table'] as $name) {
            foreach (glob(base_path("schema/migrations/*_{$name}.php")) ?: [] as $file) {
                (require $file)->up();
            }
        }
    }
}
