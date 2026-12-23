<?php

namespace App\Auth;

use App\Models\User;
use Phaseolies\Support\Facades\Auth;
use Phaseolies\Support\Facades\Hash;
use Throwable;

class Account
{
    private const TAKEN = 'Another account has this email address.';

    /**
     * Create a new Account instance
     *
     * @param User $user
     */
    public function __construct(private User $user)
    {
    }

    /**
     * Change the name and email address
     *
     * @param array<string, mixed> $input
     * @return void
     * @throws InvalidInput
     */
    public function updateProfile(array $input): void
    {
        $data = Input::validate($input, [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
        ]);

        $email = User::normalizeEmail($data['email']);
        $moved = $email !== $this->user->email;

        if ($moved) {
            PasswordCheck::confirm($this->user, $input['current_password'] ?? null, 'current_password');

            if ($this->isTaken($email)) {
                throw new InvalidInput(['email' => self::TAKEN]);
            }

            $this->user->email = $email;
            $this->user->email_verified_at = null;
        }

        $this->user->name = trim($data['name']);

        try {
            $this->user->saveAccount();
        } catch (Throwable $exception) {
            throw $moved && $this->isTaken($email) ? new InvalidInput(['email' => self::TAKEN]) : $exception;
        }

        if ($moved) {
            PasswordReset::forget($this->user);

            if (EmailVerification::isRequired()) {
                app()->defer(fn () => (new EmailVerification())->send($this->user));
            }
        }
    }

    /**
     * Change the password and log out everywhere else
     *
     * @param array<string, mixed> $input
     * @return void
     * @throws InvalidInput
     */
    public function updatePassword(array $input): void
    {
        PasswordCheck::confirm($this->user, $input['current_password'] ?? null, 'current_password');

        $password = Input::validate($input, [
            'password' => 'required|string|min:8|max:255|confirmed',
        ])['password'];

        $this->user->password = Hash::make($password);
        $this->user->saveAccount();

        PasswordReset::forget($this->user);

        Auth::logoutOtherDevices($password);
    }

    /**
     * Log out everywhere except on this device
     *
     * @param mixed $password
     * @return void
     * @throws InvalidInput
     */
    public function logoutOtherDevices(mixed $password): void
    {
        Auth::logoutOtherDevices(PasswordCheck::confirm($this->user, $password));
    }

    /**
     * Determine if another account has an email address
     *
     * @param string $email
     * @return bool
     */
    private function isTaken(string $email): bool
    {
        $owner = User::findByEmail($email);

        return $owner !== null && $owner->id !== $this->user->id;
    }
}
