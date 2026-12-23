<?php

namespace App\Ripple\Auth;

use App\Auth\Registration;
use App\Ripple\Concerns\RunsAuthActions;
use Doppar\Ripple\Attributes\Invokable;
use Doppar\Ripple\Attributes\Layout;
use Doppar\Ripple\Attributes\Title;
use Doppar\Ripple\Component;

#[Layout('foyer.layouts.auth')]
#[Title('Create an account')]
class Register extends Component
{
    use RunsAuthActions;

    public string $name = '';

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    /**
     * Require that visitors may register
     *
     * @return void
     */
    public function mount(): void
    {
        abort_if(!Registration::isOpen(), 404);
    }

    /**
     * Create an account and log in
     *
     * @return void
     */
    #[Invokable]
    public function register(): void
    {
        $url = '';

        $worked = $this->attempt(function () use (&$url): void {
            $url = (new Registration())->register([
                'name' => $this->name,
                'email' => $this->email,
                'password' => $this->password,
                'password_confirmation' => $this->password_confirmation,
            ]);
        });

        if ($worked) {
            $this->password = $this->password_confirmation = '';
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
        return view('foyer.auth.register');
    }
}
