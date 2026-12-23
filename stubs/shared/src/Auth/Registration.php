<?php

namespace App\Auth;

use App\Models\User;
use Phaseolies\Support\Facades\Auth;
use Phaseolies\Support\Facades\Hash;
use Throwable;

class Registration
{
    private const TAKEN = 'There already is an account with this email address.';

    /**
     * Determine if visitors may create an account
     *
     * @return bool
     */
    public static function isOpen(): bool
    {
        return (bool) config('foyer.registration');
    }

    /**
     * Create an account and log in, and get the address to go to
     *
     * @param array<string, mixed> $input
     * @return string
     * @throws InvalidInput
     */
    public function register(array $input): string
    {
        abort_if(!self::isOpen(), 404);

        Throttle::visitor('register', 'email', 10);

        $input = Input::validate($input, [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:8|max:255|confirmed',
        ]);

        if (User::findByEmail($input['email']) !== null) {
            throw new InvalidInput(['email' => self::TAKEN]);
        }

        $user = $this->create($input);

        Auth::login($user);

        if (EmailVerification::isRequired()) {
            app()->defer(static fn () => (new EmailVerification())->send($user));
        }

        return Login::destination();
    }

    /**
     * Save the new user
     *
     * @param array<string, mixed> $input
     * @return User
     * @throws InvalidInput
     */
    private function create(array $input): User
    {
        try {
            return User::create([
                'name' => trim($input['name']),
                'email' => User::normalizeEmail($input['email']),
                'password' => Hash::make($input['password']),
            ]);
        } catch (Throwable $exception) {
            if (User::findByEmail($input['email']) !== null) {
                throw new InvalidInput(['email' => self::TAKEN]);
            }

            throw $exception;
        }
    }
}
