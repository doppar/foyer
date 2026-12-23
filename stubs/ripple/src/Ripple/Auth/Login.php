<?php

namespace App\Ripple\Auth;

use App\Auth\Login as Attempt;
use App\Ripple\Concerns\RunsAuthActions;
use Doppar\Ripple\Attributes\Invokable;
use Doppar\Ripple\Attributes\Layout;
use Doppar\Ripple\Attributes\Locked;
use Doppar\Ripple\Attributes\Title;
use Doppar\Ripple\Component;

#[Layout('foyer.layouts.auth')]
#[Title('Log in')]
class Login extends Component
{
    use RunsAuthActions;

    public string $email = '';

    public string $password = '';

    public bool $remember = false;

    #[Locked]
    public string $status = '';

    /**
     * Show what happened on the page before
     *
     * @return void
     */
    public function mount(): void
    {
        $this->status = (string) session()->pull('status');
    }

    /**
     * Log in with an email address and a password
     *
     * @return void
     */
    #[Invokable]
    public function login(): void
    {
        $url = '';

        $worked = $this->attempt(function () use (&$url): void {
            $url = (new Attempt())->attempt([
                'email' => $this->email,
                'password' => $this->password,
                'remember' => $this->remember,
            ]);
        });

        $this->password = '';

        if ($worked) {
            $this->redirect($url, false);
        }
    }

    /**
     * Render the page
     *
     * @return mixed
     */
    public function render(): mixed
    {
        return view('foyer.auth.login');
    }
}
