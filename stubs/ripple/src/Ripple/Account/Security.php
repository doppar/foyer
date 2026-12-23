<?php

namespace App\Ripple\Account;

use App\Auth\Account;
use App\Auth\Devices;
use App\Auth\Totp;
use App\Auth\TwoFactorSetup;
use Closure;
use Doppar\Ripple\Attributes\Invokable;
use Doppar\Ripple\Attributes\Layout;
use Doppar\Ripple\Attributes\Locked;
use Doppar\Ripple\Attributes\Title;

#[Layout('foyer.layouts.account')]
#[Title('Security')]
class Security extends AccountPage
{
    public string $password = '';

    public string $code = '';

    public string $current_password = '';

    public string $new_password = '';

    public string $new_password_confirmation = '';

    #[Locked]
    public string $modal = '';

    #[Locked]
    public bool $enabled = false;

    #[Locked]
    public int $recoveryCodesLeft = 0;

    #[Locked]
    public string $secret = '';

    #[Locked]
    public array $recoveryCodes = [];

    #[Locked]
    public array $devices = [];

    /**
     * Collect what the page shows
     *
     * @return void
     */
    public function mount(): void
    {
        $this->refresh();
        $this->devices = Devices::all();
    }

    /**
     * Open a window that asks for the password
     *
     * @param string $modal
     * @return void
     */
    #[Invokable]
    public function open(string $modal): void
    {
        if (in_array($modal, ['enable', 'disable', 'codes', 'devices'], true)) {
            $this->resetValidation();
            $this->password = '';
            $this->modal = $modal;
        }
    }

    /**
     * Close the window
     *
     * @return void
     */
    #[Invokable]
    public function close(): void
    {
        match ($this->modal) {
            'setup' => $this->setup()->cancel(),
            'saved' => $this->setup()->hideRecoveryCodes(),
            default => null,
        };

        $this->resetValidation();
        $this->password = $this->code = '';
        $this->refresh();
    }

    /**
     * Start the setup of two-factor authentication
     *
     * @return void
     */
    #[Invokable]
    public function enable(): void
    {
        $this->confirmed(fn () => $this->setup()->start($this->password));
    }

    /**
     * Turn two-factor authentication on after a correct code
     *
     * @return void
     */
    #[Invokable]
    public function confirm(): void
    {
        if ($this->attempt(fn () => $this->setup()->confirm($this->code))) {
            $this->refresh();
            $this->toast('Two-factor authentication is on');
        }

        $this->code = '';
    }

    /**
     * Replace the recovery codes
     *
     * @return void
     */
    #[Invokable]
    public function replaceCodes(): void
    {
        $this->confirmed(fn () => $this->setup()->replaceRecoveryCodes($this->password), 'New recovery codes created');
    }

    /**
     * Turn two-factor authentication off
     *
     * @return void
     */
    #[Invokable]
    public function disable(): void
    {
        $this->confirmed(fn () => $this->setup()->disable($this->password), 'Two-factor authentication is off');
    }

    /**
     * Log out every device except this one
     *
     * @return void
     */
    #[Invokable]
    public function logoutOthers(): void
    {
        $this->confirmed(fn () => (new Account($this->user()))->logoutOtherDevices($this->password), 'Other devices logged out');
        $this->devices = Devices::all();
    }

    /**
     * Change the password and log out the other devices
     *
     * @return void
     */
    #[Invokable]
    public function changePassword(): void
    {
        $worked = $this->attempt(fn () => (new Account($this->user()))->updatePassword([
            'current_password' => $this->current_password,
            'password' => $this->new_password,
            'password_confirmation' => $this->new_password_confirmation,
        ]));

        if ($worked) {
            $this->current_password = $this->new_password = $this->new_password_confirmation = '';
            $this->devices = Devices::all();
            $this->toast('Password changed', 'Your other devices were logged out.');
        }
    }

    /**
     * Run an action that needs the password, and close its window when it worked
     *
     * @param Closure(): void $action
     * @param string|null $message
     * @return void
     */
    private function confirmed(Closure $action, ?string $message = null): void
    {
        $worked = $this->attempt($action);
        $this->password = '';

        if (!$worked) {
            return;
        }

        $this->refresh();

        if ($message !== null) {
            $this->toast($message);
        }
    }

    /**
     * Read the two-factor settings again, and open the window that goes with them
     *
     * @return void
     */
    private function refresh(): void
    {
        $this->enabled = $this->user()->hasTwoFactor();
        $this->recoveryCodesLeft = $this->user()->recoveryCodesLeft();
        $this->secret = $this->setup()->pending()['secret'] ?? '';
        $this->recoveryCodes = $this->setup()->recoveryCodes() ?? [];

        $this->modal = match (true) {
            $this->secret !== '' => 'setup',
            $this->recoveryCodes !== [] => 'saved',
            default => '',
        };
    }

    /**
     * Get the two-factor setup of the logged-in user
     *
     * @return TwoFactorSetup
     */
    private function setup(): TwoFactorSetup
    {
        return new TwoFactorSetup($this->user());
    }

    /**
     * Render the page
     *
     * @return mixed
     */
    public function render(): mixed
    {
        return view('foyer.account.security', [
            'qr' => $this->secret === '' ? '' : Totp::qrCode(str_replace(' ', '', $this->secret), $this->user()->email),
        ]);
    }
}
