<?php

namespace App\Auth;

use Phaseolies\Cache\RateLimiter;

class Throttle
{
    private const SECONDS = 60;

    private RateLimiter $limiter;

    /**
     * Create a new Throttle instance
     *
     * @param string $key
     * @param string $field
     * @param int $maxAttempts
     */
    public function __construct(private string $key, private string $field, private int $maxAttempts = 5)
    {
        $this->key = sha1($key);
        $this->limiter = app(RateLimiter::class);
    }

    /**
     * Limit how often one address may try something
     *
     * @param string $action
     * @param string $field
     * @param int $maxAttempts
     * @return void
     * @throws InvalidInput
     */
    public static function visitor(string $action, string $field, int $maxAttempts): void
    {
        $throttle = new self($action . '|' . request()->ip(), $field, $maxAttempts);
        $throttle->ensureAllowed();
        $throttle->hit();
    }

    /**
     * Refuse the attempt after too many
     *
     * @return void
     * @throws InvalidInput
     */
    public function ensureAllowed(): void
    {
        if (!$this->limiter->tooManyAttempts($this->key, $this->maxAttempts)) {
            return;
        }

        $seconds = $this->limiter->availableIn($this->key);

        if ($seconds <= 0) {
            $this->clear();

            return;
        }

        throw new InvalidInput([$this->field => "Too many attempts. Try again in {$seconds} seconds."]);
    }

    /**
     * Count an attempt
     *
     * @return void
     */
    public function hit(): void
    {
        $this->limiter->hit($this->key, self::SECONDS);
    }

    /**
     * Count a wrong attempt and refuse it
     *
     * @param string $message
     * @return never
     * @throws InvalidInput
     */
    public function fail(string $message): never
    {
        $this->hit();

        throw new InvalidInput([$this->field => $message]);
    }

    /**
     * Forget the attempts
     *
     * @return void
     */
    public function clear(): void
    {
        $this->limiter->clear($this->key);
    }
}
