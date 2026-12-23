<?php

namespace App\Auth;

use App\Models\User;
use Phaseolies\Support\Facades\Auth;

class TwoFactorChallenge
{
    private const USER_KEY = '2fa_web_user_id';

    private const EXPIRES_KEY = 'two_factor_expires';

    private const SECONDS = 600;

    /**
     * Wait for the code of a user whose password was correct
     *
     * @return void
     */
    public function begin(): void
    {
        session()->regenerate();
        session()->put(self::EXPIRES_KEY, time() + self::SECONDS);
    }

    /**
     * Get the user who still has to enter a code
     *
     * @return User|null
     */
    public function user(): ?User
    {
        $id = session()->get(self::USER_KEY);

        if ($id === null || (int) session()->get(self::EXPIRES_KEY, 0) < time()) {
            return null;
        }

        $user = User::find($id);

        return $user !== null && $user->hasTwoFactor() ? $user : null;
    }

    /**
     * Finish the login with a code, and get the address to go to
     *
     * @param array<string, mixed> $input
     * @return string
     * @throws InvalidInput
     */
    public function complete(array $input): string
    {
        $user = $this->user();

        if ($user === null) {
            return '/login';
        }

        $recovery = filter_var($input['recovery'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $code = Input::validate($input, ['code' => 'required|string|max:20'])['code'];

        $throttle = new Throttle('two-factor:' . $user->id, 'code');
        $throttle->ensureAllowed();

        if (!($recovery ? $user->acceptRecoveryCode($code) : $user->acceptTwoFactorCode($code))) {
            $throttle->fail('That code is not correct.');
        }

        $throttle->clear();

        Auth::completeTwoFactorLogin();

        session()->forget(self::EXPIRES_KEY);

        return Login::destination();
    }
}
