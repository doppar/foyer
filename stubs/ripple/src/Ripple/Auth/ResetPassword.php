<?php

namespace App\Ripple\Auth;

use App\Auth\PasswordReset;
use App\Ripple\Concerns\RunsAuthActions;
use Doppar\Ripple\Attributes\Invokable;
use Doppar\Ripple\Attributes\Layout;
use Doppar\Ripple\Attributes\Locked;
use Doppar\Ripple\Attributes\Title;
use Doppar\Ripple\Component;

#[Layout('foyer.layouts.auth')]
#[Title('Choose a password')]
class ResetPassword extends Component
{
    use RunsAuthActions;

    #[Locked]
    public string $token = '';

    #[Locked]
    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    /**
     * Read the address from the link
     *
     * @return void
     */
    public function mount(): void
    {
        $this->email = (string) request()->input('email');
    }

    /**
     * Choose a new password
     *
     * @return void
     */
    #[Invokable]
    public function save(): void
    {
        $worked = $this->attempt(fn () => (new PasswordReset())->complete([
            'token' => $this->token,
            'email' => $this->email,
            'password' => $this->password,
            'password_confirmation' => $this->password_confirmation,
        ]));

        $this->password = $this->password_confirmation = '';

        if ($worked) {
            session()->flash('status', 'Your password is changed. Log in with the new one.');
            $this->redirect('/login', false);
        }
    }

    /**
     * Render the page
     *
     * @return mixed
     */
    public function render(): mixed
    {
        return view('foyer.auth.reset-password');
    }
}
