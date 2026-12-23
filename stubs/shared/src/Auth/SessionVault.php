<?php

namespace App\Auth;

use Phaseolies\Support\Facades\Crypt;

class SessionVault
{
    private const SECONDS = 600;

    /**
     * Create a new SessionVault instance
     *
     * @param string $key
     */
    public function __construct(private string $key){}

    /**
     * Keep a secret for ten minutes, encrypted
     *
     * @param array<int|string, mixed> $value
     * @return void
     */
    public function put(array $value): void
    {
        session()->put($this->key, [
            'value' => Crypt::encrypt((string) json_encode($value)),
            'expires' => time() + self::SECONDS,
        ]);
    }

    /**
     * Get the secret, or null when there is none
     *
     * @return array<int|string, mixed>|null
     */
    public function get(): ?array
    {
        $stored = session()->get($this->key);

        if (!is_array($stored) || (int) ($stored['expires'] ?? 0) < time()) {
            return null;
        }

        $value = Crypt::decrypt((string) $stored['value']);

        return is_string($value) ? json_decode($value, true) : $value;
    }

    /**
     * Throw the secret away
     *
     * @return void
     */
    public function forget(): void
    {
        session()->forget($this->key);
    }
}
