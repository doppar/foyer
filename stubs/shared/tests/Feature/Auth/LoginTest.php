<?php

namespace Tests\Feature\Auth;

use App\Auth\Login;
use App\Auth\Registration;
use App\Models\User;
use Phaseolies\Support\Facades\Auth;
use Tests\Support\TestsAccounts;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use TestsAccounts;

    /**
     * Test that a user logs in with an address in any mix of capitals
     *
     * @return void
     */
    public function test_a_user_logs_in(): void
    {
        $user = $this->createUser();

        $url = (new Login())->attempt(['email' => ' SAM@Example.com ', 'password' => self::PASSWORD]);

        $this->assertSame(config('foyer.home'), $url);
        $this->assertSame($user->id, Auth::id());
    }

    /**
     * Test that the login continues to the page the visitor asked for
     *
     * @return void
     */
    public function test_the_login_continues_to_the_page_asked_for(): void
    {
        $this->createUser();
        session()->put('url.intended', '/security');

        $this->assertSame('/security', (new Login())->attempt(['email' => 'sam@example.com', 'password' => self::PASSWORD]));
    }

    /**
     * Test that a wrong password and an unknown address get the same answer
     *
     * @return void
     */
    public function test_a_failed_login_does_not_tell_who_has_an_account(): void
    {
        $this->createUser();

        $wrong = $this->errorsOf(fn () => (new Login())->attempt(['email' => 'sam@example.com', 'password' => 'wrong']));
        $unknown = $this->errorsOf(fn () => (new Login())->attempt(['email' => 'nobody@example.com', 'password' => 'wrong']));

        $this->assertArrayHasKey('email', $wrong);
        $this->assertSame($wrong, $unknown);
        $this->assertFalse(Auth::check());
    }

    /**
     * Test that a password is taken as it was typed
     *
     * @return void
     */
    public function test_spaces_belong_to_the_password(): void
    {
        (new Registration())->register([
            'name' => 'Sam',
            'email' => 'sam@example.com',
            'password' => ' spaced out ',
            'password_confirmation' => ' spaced out ',
        ]);
        $this->forgetVisitor();

        $this->assertNotSame([], $this->errorsOf(fn () => (new Login())->attempt(['email' => 'sam@example.com', 'password' => 'spaced out'])));
        $this->assertSame([], $this->errorsOf(fn () => (new Login())->attempt(['email' => 'sam@example.com', 'password' => ' spaced out '])));
    }

    /**
     * Test that guessing passwords stops after a few attempts, even for the right one
     *
     * @return void
     */
    public function test_failed_logins_are_limited(): void
    {
        $this->createUser();

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->errorsOf(fn () => (new Login())->attempt(['email' => 'sam@example.com', 'password' => 'wrong']));
        }

        $errors = $this->errorsOf(fn () => (new Login())->attempt(['email' => 'sam@example.com', 'password' => self::PASSWORD]));

        $this->assertStringContainsString('Too many attempts', implode(' ', $errors['email']));
        $this->assertFalse(Auth::check());
    }

    /**
     * Test that registering creates an account and logs in
     *
     * @return void
     */
    public function test_a_visitor_registers(): void
    {
        $url = (new Registration())->register([
            'name' => 'Sam',
            'email' => 'Sam@Example.com',
            'password' => self::PASSWORD,
            'password_confirmation' => self::PASSWORD,
        ]);

        $this->assertSame(config('foyer.home'), $url);
        $this->assertSame('sam@example.com', User::find(Auth::id())->email);
    }

    /**
     * Test that registering refuses input that is not complete
     *
     * @return void
     */
    public function test_registering_refuses_wrong_input(): void
    {
        $this->createUser();
        $input = ['name' => 'Sam', 'email' => 'new@example.com', 'password' => self::PASSWORD, 'password_confirmation' => self::PASSWORD];
        $errors = fn (array $changes): array => array_keys($this->errorsOf(fn () => (new Registration())->register([...$input, ...$changes])));

        $this->assertSame(['email'], $errors(['email' => 'SAM@example.com']));
        $this->assertSame(['email'], $errors(['email' => 'not an address']));
        $this->assertSame(['password'], $errors(['password' => 'short', 'password_confirmation' => 'short']));
        $this->assertSame(['password'], $errors(['password_confirmation' => 'different']));
        $this->assertSame(['password'], $errors(['password_confirmation' => null]));
        $this->assertSame(['name'], $errors(['name' => ['an', 'array']]));
        $this->assertFalse(Auth::check());
    }

    /**
     * Test that the setting closes registration
     *
     * @return void
     */
    public function test_registration_can_be_closed(): void
    {
        $this->assertTrue(Registration::isOpen());

        $this->configure(['registration' => false]);

        $this->assertFalse(Registration::isOpen());
    }
}
