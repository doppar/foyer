<?php

namespace Tests\Feature\Auth;

use App\Auth\Account;
use App\Auth\EmailVerification;
use App\Auth\Login;
use App\Auth\PasswordReset;
use App\Models\User;
use Phaseolies\Support\Facades\Auth;
use Tests\Support\TestsAccounts;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use TestsAccounts;

    /**
     * Test that a new email address needs the password and has to be confirmed again
     *
     * @return void
     */
    public function test_a_user_changes_their_email_address(): void
    {
        $user = $this->createUser();
        $user->markEmailAsVerified();
        $input = ['name' => 'Sam J.', 'email' => 'New@example.com'];

        $this->assertArrayHasKey('current_password', $this->errorsOf(fn () => (new Account($user))->updateProfile($input)));
        $this->assertSame('sam@example.com', User::find($user->id)->email);

        (new Account($user))->updateProfile([...$input, 'current_password' => self::PASSWORD]);
        $saved = User::find($user->id);

        $this->assertSame(['Sam J.', 'new@example.com'], [$saved->name, $saved->email]);
        $this->assertFalse($saved->hasVerifiedEmail());
    }

    /**
     * Test that two accounts cannot have the same address
     *
     * @return void
     */
    public function test_an_address_belongs_to_one_account(): void
    {
        $this->createUser('taken@example.com');
        $user = $this->createUser();
        $input = ['name' => 'Sam', 'email' => 'Taken@example.com', 'current_password' => self::PASSWORD];

        $this->assertArrayHasKey('email', $this->errorsOf(fn () => (new Account($user))->updateProfile($input)));
    }

    /**
     * Test that a new password replaces the old one
     *
     * @return void
     */
    public function test_a_user_changes_their_password(): void
    {
        $user = $this->createUser();
        Auth::login($user);
        $input = ['current_password' => self::PASSWORD, 'password' => 'battery staple', 'password_confirmation' => 'battery staple'];

        $this->assertArrayHasKey('current_password', $this->errorsOf(fn () => (new Account($user))->updatePassword([...$input, 'current_password' => 'wrong'])));

        (new Account($user))->updatePassword($input);
        $this->forgetVisitor();

        $this->assertNotSame([], $this->errorsOf(fn () => (new Login())->attempt(['email' => 'sam@example.com', 'password' => self::PASSWORD])));
        $this->assertSame([], $this->errorsOf(fn () => (new Login())->attempt(['email' => 'sam@example.com', 'password' => 'battery staple'])));
    }

    /**
     * Test that an emailed link changes the password once
     *
     * @return void
     */
    public function test_a_link_resets_the_password(): void
    {
        $user = $this->createUser();
        $answer = $this->request(fn () => (new PasswordReset())->request(['email' => 'SAM@example.com']));
        $path = $this->mailedPath('/reset-password/');
        $input = [
            'token' => basename((string) parse_url($path, PHP_URL_PATH)),
            'email' => 'sam@example.com',
            'password' => 'battery staple',
            'password_confirmation' => 'battery staple',
        ];

        $this->assertSame($answer, $this->request(fn () => (new PasswordReset())->request(['email' => 'nobody@example.com'])));
        $this->assertCount(1, $this->mailbox->messages);
        $this->assertArrayHasKey('password', $this->errorsOf(fn () => (new PasswordReset())->complete([...$input, 'token' => str_repeat('a', 64)])));

        (new PasswordReset())->complete($input);

        $this->assertArrayHasKey('password', $this->errorsOf(fn () => (new PasswordReset())->complete($input)));
        $this->assertTrue(User::find($user->id)->hasVerifiedEmail());
        $this->assertSame(config('foyer.home'), (new Login())->attempt(['email' => 'sam@example.com', 'password' => 'battery staple']));
    }

    /**
     * Test that a link confirms the address it was sent to and no other
     *
     * @return void
     */
    public function test_a_link_confirms_the_email_address(): void
    {
        $this->configure(['verify_email' => true]);
        $user = $this->createUser();
        $verification = new EmailVerification();
        $verification->send($user);
        [$id, $expires, $signature] = array_slice(explode('/', $this->mailedPath('/verify-email/')), 2);

        $this->assertTrue(EmailVerification::isPending(User::find($user->id)));
        $this->assertFalse($verification->verify($id, (int) $expires + 1, $signature));
        $this->assertFalse($verification->verify($id, (int) $expires, strrev($signature)));

        $user->email = 'other@example.com';
        $user->saveAccount();
        $this->assertFalse($verification->verify($id, (int) $expires, $signature));

        $user->email = 'sam@example.com';
        $user->saveAccount();
        $this->assertTrue($verification->verify($id, (int) $expires, $signature));
        $this->assertFalse(EmailVerification::isPending(User::find($user->id)));
    }
}
