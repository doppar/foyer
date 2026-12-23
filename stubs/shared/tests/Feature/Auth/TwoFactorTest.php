<?php

namespace Tests\Feature\Auth;

use App\Auth\Login;
use App\Auth\Totp;
use App\Auth\TwoFactorChallenge;
use App\Auth\TwoFactorSetup;
use App\Models\User;
use Phaseolies\Support\Facades\Auth;
use Tests\Support\TestsAccounts;
use Tests\TestCase;

class TwoFactorTest extends TestCase
{
    use TestsAccounts;

    /**
     * Test that a code proves the app works before two-factor authentication is on
     *
     * @return void
     */
    public function test_a_code_turns_it_on(): void
    {
        $user = $this->createUser();
        $setup = new TwoFactorSetup($user);

        $this->assertArrayHasKey('password', $this->errorsOf(fn () => $setup->start('wrong')));

        $setup->start(self::PASSWORD);
        $secret = str_replace(' ', '', $setup->pending()['secret']);

        $this->assertStringStartsWith('data:image/', $setup->pending()['qr']);
        $this->assertArrayHasKey('code', $this->errorsOf(fn () => $setup->confirm('000')));
        $this->assertFalse(User::find($user->id)->hasTwoFactor());

        $setup->confirm(Totp::at($secret, $this->step()));

        $this->assertTrue(User::find($user->id)->hasTwoFactor());
        $this->assertCount(8, $setup->recoveryCodes());

        $setup->hideRecoveryCodes();

        $this->assertNull($setup->recoveryCodes());
    }

    /**
     * Test that a password alone does not log in
     *
     * @return void
     */
    public function test_the_login_asks_for_a_code(): void
    {
        [$user, $secret] = $this->protectedUser();

        $this->assertSame('/login/two-factor', $this->login());
        $this->assertFalse(Auth::check());

        $challenge = new TwoFactorChallenge();

        $this->assertArrayHasKey('code', $this->errorsOf(fn () => $challenge->complete(['code' => '000'])));
        $this->assertSame(config('foyer.home'), $challenge->complete(['code' => Totp::at($secret, $this->step())]));
        $this->assertSame($user->id, Auth::id());
    }

    /**
     * Test that a code cannot be used again by someone who saw it
     *
     * @return void
     */
    public function test_a_code_works_once(): void
    {
        [, $secret] = $this->protectedUser();
        $code = Totp::at($secret, $this->step());

        $this->login();
        (new TwoFactorChallenge())->complete(['code' => $code]);
        $this->forgetVisitor();
        $this->login();

        $this->assertArrayHasKey('code', $this->errorsOf(fn () => (new TwoFactorChallenge())->complete(['code' => $code])));
        $this->assertFalse(Auth::check());
    }

    /**
     * Test that the code that turned it on cannot be used to log in
     *
     * @return void
     */
    public function test_the_code_of_the_setup_is_used(): void
    {
        $user = $this->createUser();
        $setup = new TwoFactorSetup($user);
        $setup->start(self::PASSWORD);
        $code = Totp::at(str_replace(' ', '', $setup->pending()['secret']), $this->step());
        $setup->confirm($code);

        $this->assertFalse(User::find($user->id)->acceptTwoFactorCode($code));
    }

    /**
     * Test that each recovery code logs in once
     *
     * @return void
     */
    public function test_a_recovery_code_works_once(): void
    {
        [$user, , $codes] = $this->protectedUser();

        $this->login();
        $this->assertSame(config('foyer.home'), (new TwoFactorChallenge())->complete(['code' => strtoupper($codes[0]), 'recovery' => true]));
        $this->assertSame(7, User::find($user->id)->recoveryCodesLeft());

        $this->forgetVisitor();
        $this->login();

        $this->assertArrayHasKey('code', $this->errorsOf(fn () => (new TwoFactorChallenge())->complete(['code' => $codes[0], 'recovery' => true])));
    }

    /**
     * Test that there is nothing to complete without a password
     *
     * @return void
     */
    public function test_the_challenge_needs_a_password(): void
    {
        $this->protectedUser();

        $this->assertNull((new TwoFactorChallenge())->user());
        $this->assertSame('/login', (new TwoFactorChallenge())->complete(['code' => '123456']));
        $this->assertFalse(Auth::check());
    }

    /**
     * Test that guessing codes stops after a few attempts
     *
     * @return void
     */
    public function test_failed_codes_are_limited(): void
    {
        [, $secret] = $this->protectedUser();
        $this->login();
        $challenge = new TwoFactorChallenge();

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->errorsOf(fn () => $challenge->complete(['code' => '000']));
        }

        $errors = $this->errorsOf(fn () => $challenge->complete(['code' => Totp::at($secret, $this->step())]));

        $this->assertStringContainsString('Too many attempts', implode(' ', $errors['code']));
    }

    /**
     * Test that the password turns it off
     *
     * @return void
     */
    public function test_the_password_turns_it_off(): void
    {
        [$user] = $this->protectedUser();
        $setup = new TwoFactorSetup(User::find($user->id));

        $this->assertArrayHasKey('password', $this->errorsOf(fn () => $setup->disable('wrong')));

        $setup->disable(self::PASSWORD);

        $this->assertFalse(User::find($user->id)->hasTwoFactor());
        $this->assertSame(0, User::find($user->id)->recoveryCodesLeft());
    }

    /**
     * Create a user with two-factor authentication
     *
     * @return array{User, string, array<int, string>}
     */
    private function protectedUser(): array
    {
        $user = $this->createUser();
        $secret = Totp::secret();

        return [$user, $secret, $user->enableTwoFactor($secret, $this->step() - 5)];
    }

    /**
     * Log in with the password
     *
     * @return string
     */
    private function login(): string
    {
        return (new Login())->attempt(['email' => 'sam@example.com', 'password' => self::PASSWORD]);
    }

    /**
     * Get the current time step
     *
     * @return int
     */
    private function step(): int
    {
        return intdiv(time(), 30);
    }
}
