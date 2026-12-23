<?php

namespace App\Auth;

use App\Models\User;
use Phaseolies\Support\Facades\Auth;
use Phaseolies\Support\Facades\Hash;

class Login
{
    /**
     * Log a user in, and get the address to go to
     *
     * @param array<string, mixed> $input
     * @return string
     * @throws InvalidInput
     */
    public function attempt(array $input): string
    {
        $remember = filter_var($input['remember'] ?? false, FILTER_VALIDATE_BOOLEAN);

        $input = Input::validate($input, [
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|max:255',
        ]);

        Throttle::visitor('login', 'email', 30);

        $email = User::normalizeEmail($input['email']);
        $throttle = new Throttle('login:' . $email . '|' . request()->ip(), 'email');
        $throttle->ensureAllowed();

        $user = User::findByEmail($email);

        $matches = Hash::check($input['password'], $user === null ? Hash::make('no account') : $user->password);

        if ($user === null || !$matches) {
            $throttle->fail('The email address or password is not correct.');
        }

        $throttle->clear();

        Auth::login($user, $remember);

        if ($user->hasTwoFactor()) {
            (new TwoFactorChallenge())->begin();

            return '/login/two-factor';
        }

        return self::destination();
    }

    /**
     * Get the page someone was on their way to, or the home page
     *
     * @return string
     */
    public static function destination(): string
    {
        return (string) (session()->pull('url.intended') ?: config('foyer.home'));
    }
}
