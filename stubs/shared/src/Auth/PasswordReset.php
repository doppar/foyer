<?php

namespace App\Auth;

use App\Models\User;
use Phaseolies\Support\Facades\DB;
use Phaseolies\Support\Facades\Hash;

class PasswordReset
{
    private const MINUTES = 60;

    /**
     * Email a link to choose a new password, and get what to tell the visitor
     *
     * @param array<string, mixed> $input
     * @return string
     * @throws InvalidInput
     */
    public function request(array $input): string
    {
        $email = Input::validate($input, ['email' => 'required|string|email|max:255'])['email'];

        Throttle::visitor('forgot-password', 'email', 6);

        app()->defer(function () use ($email): void {
            $user = User::findByEmail($email);

            if ($user !== null && !$this->isRecent($user)) {
                $this->send($user);
            }
        });

        return 'If there is an account with this email address, we have sent a link to choose a new password. It works for one hour.';
    }

    /**
     * Choose a new password with a link
     *
     * @param array<string, mixed> $input
     * @return void
     * @throws InvalidInput
     */
    public function complete(array $input): void
    {
        Throttle::visitor('reset-password', 'password', 10);

        $input = Input::validate($input, [
            'token' => 'required|string|max:64',
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:8|max:255|confirmed',
        ]);

        $user = $this->redeem($input['token'], $input['email']);

        if ($user === null) {
            throw new InvalidInput(['password' => 'This link is not valid any more. Ask for a new one.']);
        }

        self::forget($user);

        $user->password = Hash::make($input['password']);
        $user->remember_token = null;
        $user->saveAccount();

        // The link arrived at this address, so it belongs to them.
        $user->markEmailAsVerified();
    }

    /**
     * Make the open link of a user stop working
     *
     * @param User $user
     * @return void
     */
    public static function forget(User $user): void
    {
        DB::execute('DELETE FROM password_resets WHERE user_id = ?', [(string) $user->id]);
    }

    /**
     * Create a link, which replaces an older one, and email it
     *
     * @param User $user
     * @return void
     */
    private function send(User $user): void
    {
        $token = bin2hex(random_bytes(32));

        self::forget($user);

        DB::execute('INSERT INTO password_resets (user_id, token, expires_at, created_at) VALUES (?, ?, ?, ?)', [
            (string) $user->id,
            hash('sha256', $token),
            (string) now()->addMinutes(self::MINUTES),
            (string) now(),
        ]);

        $site = (string) config('app.name');

        LinkMail::deliver(
            $user,
            "Choose a new password for {$site}",
            'Someone asked for a new password for your account.',
            'Choose new password',
            '/reset-password/' . $token . '?' . http_build_query(['email' => $user->email]),
            'This link works for one hour. If it was not you, ignore this email: nothing changes.',
        );
    }

    /**
     * Determine if a link was sent less than a minute ago
     *
     * @param User $user
     * @return bool
     */
    private function isRecent(User $user): bool
    {
        return DB::query('SELECT id FROM password_resets WHERE user_id = ? AND created_at > ?', [
            (string) $user->id,
            (string) now()->subMinute(),
        ])->count() > 0;
    }

    /**
     * Use up a link and get the user it was made for
     *
     * @param string $token
     * @param string $email
     * @return User|null
     */
    private function redeem(string $token, string $email): ?User
    {
        $user = User::findByEmail($email);

        if ($user === null) {
            return null;
        }

        $used = DB::execute('DELETE FROM password_resets WHERE user_id = ? AND token = ? AND expires_at > ?', [
            (string) $user->id,
            hash('sha256', $token),
            (string) now(),
        ]);

        return $used > 0 ? $user : null;
    }
}
