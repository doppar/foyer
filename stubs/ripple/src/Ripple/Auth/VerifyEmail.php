<?php

namespace App\Ripple\Auth;

use App\Auth\EmailVerification;
use App\Ripple\Concerns\RunsAuthActions;
use Doppar\Ripple\Attributes\Invokable;
use Doppar\Ripple\Attributes\Layout;
use Doppar\Ripple\Attributes\Locked;
use Doppar\Ripple\Attributes\Title;
use Doppar\Ripple\Component;
use Phaseolies\Support\Facades\Auth;

#[Layout('foyer.layouts.auth')]
#[Title('Confirm your email address')]
class VerifyEmail extends Component
{
    use RunsAuthActions;

    #[Locked]
    public string $address = '';

    #[Locked]
    public string $status = '';

    /**
     * Show the address that has to be confirmed
     *
     * @return void
     */
    public function mount(): void
    {
        $user = Auth::user();

        if (!EmailVerification::isPending($user)) {
            $this->leave((string) config('foyer.home'));
        }

        $this->address = $user->email;
        $this->status = (string) session()->pull('status');
    }

    /**
     * Email the link again
     *
     * @return void
     */
    #[Invokable]
    public function send(): void
    {
        $user = Auth::user();

        if ($user === null) {
            $this->redirect('/login', false);
        }

        $this->status = '';

        if ($this->attempt(fn () => (new EmailVerification())->resend($user))) {
            $this->status = 'We have sent a new link.';
        }
    }

    /**
     * Render the page
     *
     * @return mixed
     */
    public function render(): mixed
    {
        return view('foyer.auth.verify-email');
    }
}
