<?php

namespace App\Models\Concerns;

use App\Auth\Totp;
use Phaseolies\Support\Facades\Crypt;
use Phaseolies\Support\Facades\DB;

trait HasAccount
{
    /**
     * Find a user by email address, in any mix of capitals
     *
     * @param string $email
     * @return self|null
     */
    public static function findByEmail(string $email): ?self
    {
        return self::where('email', self::normalizeEmail($email))->first();
    }

    /**
     * Get an email address the way it is stored
     *
     * @param string $email
     * @return string
     */
    public static function normalizeEmail(string $email): string
    {
        return mb_strtolower(trim($email));
    }

    /**
     * Determine if the user confirmed their email address
     *
     * @return bool
     */
    public function hasVerifiedEmail(): bool
    {
        return $this->email_verified_at !== null;
    }

    /**
     * Remember that the email address belongs to the user
     *
     * @return void
     */
    public function markEmailAsVerified(): void
    {
        if (!$this->hasVerifiedEmail()) {
            $this->email_verified_at = (string) now();
            $this->saveAccount();
        }
    }

    /**
     * Determine if the user logs in with a code
     *
     * @return bool
     */
    public function hasTwoFactor(): bool
    {
        return $this->two_factor_secret !== null;
    }

    /**
     * Ask for a code at the next login, and get the recovery codes
     *
     * @param string $secret
     * @param int $step
     * @return array<int, string>
     */
    public function enableTwoFactor(string $secret, int $step): array
    {
        $this->two_factor_secret = Crypt::encrypt($secret);
        $this->two_factor_last_step = $step;

        return $this->replaceRecoveryCodes();
    }

    /**
     * Stop asking for a code
     *
     * @return void
     */
    public function disableTwoFactor(): void
    {
        $this->two_factor_secret = null;
        $this->two_factor_recovery_codes = null;
        $this->two_factor_last_step = 0;
        $this->saveAccount();
    }

    /**
     * Create new recovery codes, of which only hashes are stored
     *
     * @return array<int, string>
     */
    public function replaceRecoveryCodes(): array
    {
        $codes = array_map(
            static fn (): string => implode('-', str_split(bin2hex(random_bytes(5)), 5)),
            range(1, 8),
        );

        $this->two_factor_recovery_codes = json_encode(array_map($this->hashRecoveryCode(...), $codes));
        $this->saveAccount();

        return $codes;
    }

    /**
     * Count the unused recovery codes
     *
     * @return int
     */
    public function recoveryCodesLeft(): int
    {
        return count($this->recoveryCodeHashes());
    }

    /**
     * Use a code from the authenticator app, which works once
     *
     * @param string $code
     * @return bool
     */
    public function acceptTwoFactorCode(string $code): bool
    {
        $step = $this->hasTwoFactor() ? Totp::step((string) Crypt::decrypt($this->two_factor_secret), $code) : null;

        return $step !== null && DB::execute(
            "UPDATE {$this->getTable()} SET two_factor_last_step = ? WHERE id = ? AND two_factor_last_step < ?",
            [$step, $this->id, $step],
        ) > 0;
    }

    /**
     * Use a recovery code, which works once
     *
     * @param string $code
     * @return bool
     */
    public function acceptRecoveryCode(string $code): bool
    {
        $hashes = $this->recoveryCodeHashes();

        $remaining = array_values(array_diff($hashes, [$this->hashRecoveryCode($code)]));

        return count($remaining) < count($hashes) && DB::execute(
            "UPDATE {$this->getTable()} SET two_factor_recovery_codes = ? WHERE id = ? AND two_factor_recovery_codes = ?",
            [json_encode($remaining), $this->id, $this->two_factor_recovery_codes],
        ) > 0;
    }

    /**
     * Save the changes, also to the columns that forms may not fill in
     *
     * @return void
     */
    public function saveAccount(): void
    {
        $creatable = $this->creatable;

        $this->creatable = array_values(array_unique([
            ...$creatable,
            'name',
            'email',
            'password',
            'remember_token',
            'email_verified_at',
            'two_factor_secret',
            'two_factor_recovery_codes',
            'two_factor_last_step',
        ]));

        try {
            $this->save();
        } finally {
            $this->creatable = $creatable;
        }
    }

    /**
     * Get the hashes of the unused recovery codes
     *
     * @return array<int, string>
     */
    private function recoveryCodeHashes(): array
    {
        return json_decode((string) $this->two_factor_recovery_codes, true) ?: [];
    }

    /**
     * Hash a recovery code
     *
     * @param string $code
     * @return string
     */
    private function hashRecoveryCode(string $code): string
    {
        return hash('sha256', strtolower((string) preg_replace('/[^a-z0-9]/i', '', $code)));
    }
}
