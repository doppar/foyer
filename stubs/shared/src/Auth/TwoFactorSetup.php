<?php

namespace App\Auth;

use App\Models\User;

class TwoFactorSetup
{
    private SessionVault $secret;

    private SessionVault $codes;

    /**
     * Create a new TwoFactorSetup instance
     *
     * @param User $user
     */
    public function __construct(private User $user)
    {
        $this->secret = new SessionVault('two_factor_setup');
        $this->codes = new SessionVault('two_factor_codes');
    }

    /**
     * Create a secret, which counts once a code proves that the app works
     *
     * @param mixed $password
     * @return void
     * @throws InvalidInput
     */
    public function start(mixed $password): void
    {
        PasswordCheck::confirm($this->user, $password);

        if ($this->user->hasTwoFactor()) {
            throw new InvalidInput(['password' => 'Two-factor authentication is already on.']);
        }

        $this->secret->put(['secret' => Totp::secret()]);
    }

    /**
     * Get the QR code to scan while the setup is not finished
     *
     * @return array{secret: string, qr: string}|null
     */
    public function pending(): ?array
    {
        $secret = $this->user->hasTwoFactor() ? null : ($this->secret->get()['secret'] ?? null);

        return $secret === null ? null : [
            'secret' => implode(' ', str_split($secret, 4)),
            'qr' => Totp::qrCode($secret, $this->user->email),
        ];
    }

    /**
     * Stop the setup
     *
     * @return void
     */
    public function cancel(): void
    {
        $this->secret->forget();
    }

    /**
     * Turn two-factor authentication on with a code from the app
     *
     * @param mixed $code
     * @return void
     * @throws InvalidInput
     */
    public function confirm(mixed $code): void
    {
        $code = Input::validate(['code' => $code], ['code' => 'required|string|max:20'])['code'];

        $throttle = new Throttle('two-factor-setup:' . $this->user->id, 'code', 10);
        $throttle->ensureAllowed();

        $secret = $this->user->hasTwoFactor() ? null : ($this->secret->get()['secret'] ?? null);

        if ($secret === null) {
            throw new InvalidInput(['code' => 'The setup took too long. Start again.']);
        }

        $step = Totp::step($secret, $code);

        if ($step === null) {
            $throttle->fail('That code is not correct. Check the app and try again.');
        }

        $throttle->clear();

        $this->codes->put($this->user->enableTwoFactor($secret, $step));
        $this->secret->forget();
    }

    /**
     * Replace the recovery codes
     *
     * @param mixed $password
     * @return void
     * @throws InvalidInput
     */
    public function replaceRecoveryCodes(mixed $password): void
    {
        PasswordCheck::confirm($this->user, $password);

        abort_if(!$this->user->hasTwoFactor(), 404);

        $this->codes->put($this->user->replaceRecoveryCodes());
    }

    /**
     * Get new recovery codes until the user has saved them
     *
     * @return array<int, string>|null
     */
    public function recoveryCodes(): ?array
    {
        return $this->user->hasTwoFactor() ? $this->codes->get() : null;
    }

    /**
     * Stop showing the recovery codes
     *
     * @return void
     */
    public function hideRecoveryCodes(): void
    {
        $this->codes->forget();
    }

    /**
     * Turn two-factor authentication off
     *
     * @param mixed $password
     * @return void
     * @throws InvalidInput
     */
    public function disable(mixed $password): void
    {
        PasswordCheck::confirm($this->user, $password);

        $this->user->disableTwoFactor();
        $this->codes->forget();
    }
}
