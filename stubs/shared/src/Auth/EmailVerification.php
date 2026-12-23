<?php

namespace App\Auth;

use App\Models\User;
use Phaseolies\Support\Facades\Crypt;

class EmailVerification
{
    private const MINUTES = 24 * 60;

    /**
     * Determine if people have to confirm their email address
     *
     * @return bool
     */
    public static function isRequired(): bool
    {
        return (bool) config('foyer.verify_email');
    }

    /**
     * Determine if a user still has to confirm their email address
     *
     * @param User $user
     * @return bool
     */
    public static function isPending(User $user): bool
    {
        return self::isRequired() && !$user->hasVerifiedEmail();
    }

    /**
     * Email the link again
     *
     * @param User $user
     * @return void
     * @throws InvalidInput
     */
    public function resend(User $user): void
    {
        $throttle = new Throttle('verify-email:' . $user->id, 'email', 3);
        $throttle->ensureAllowed();
        $throttle->hit();

        app()->defer(fn () => $this->send($user));
    }

    /**
     * Email a link that confirms the address
     *
     * @param User $user
     * @return void
     */
    public function send(User $user): void
    {
        $expires = time() + self::MINUTES * 60;

        LinkMail::deliver(
            $user,
            'Confirm your email address for ' . config('app.name'),
            'Confirm that this is your email address.',
            'Confirm email address',
            "/verify-email/{$user->id}/{$expires}/" . $this->signature($user, $expires),
            'This link works for one day. If you did not create an account, ignore this email.',
        );
    }

    /**
     * Confirm an address with the link that was sent to it
     *
     * @param string $id
     * @param int $expires
     * @param string $signature
     * @return bool
     */
    public function verify(string $id, int $expires, string $signature): bool
    {
        $user = User::find($id);

        if ($user === null || $expires < time() || !hash_equals($this->signature($user, $expires), $signature)) {
            return false;
        }

        $user->markEmailAsVerified();

        return true;
    }

    /**
     * Sign a link, so it only works for this user and address
     *
     * @param User $user
     * @param int $expires
     * @return string
     */
    private function signature(User $user, int $expires): string
    {
        return hash_hmac('sha256', implode('|', ['verify-email', $user->id, $user->email, $expires]), Crypt::getAppKey());
    }
}
