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
#[Title('Forgot password')]
class ForgotPassword extends Component
{
    use RunsAuthActions;

    public string $email = '';

    #[Locked]
    public string $status = '';

    /**
     * Email a link to choose a new password
     *
     * @return void
     */
    #[Invokable]
    public function send(): void
    {
        $worked = $this->attempt(function (): void {
            $this->status = (new PasswordReset())->request(['email' => $this->email]);
        });

        if ($worked) {
            $this->email = '';
        }
    }

    /**
     * Render the page
     *
     * @return mixed
     */
    public function render(): mixed
    {
        return view('foyer.auth.forgot-password');
    }
}
