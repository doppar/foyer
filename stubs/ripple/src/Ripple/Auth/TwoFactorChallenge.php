<?php

namespace App\Ripple\Auth;

use App\Auth\TwoFactorChallenge as Challenge;
use App\Ripple\Concerns\RunsAuthActions;
use Doppar\Ripple\Attributes\Invokable;
use Doppar\Ripple\Attributes\Layout;
use Doppar\Ripple\Attributes\Locked;
use Doppar\Ripple\Attributes\Title;
use Doppar\Ripple\Component;

#[Layout('foyer.layouts.auth')]
#[Title('Two-factor authentication')]
class TwoFactorChallenge extends Component
{
    use RunsAuthActions;

    public string $code = '';

    #[Locked]
    public bool $recovery = false;

    /**
     * Require a correct password first
     *
     * @return void
     */
    public function mount(): void
    {
        if ((new Challenge())->user() === null) {
            $this->leave('/login');
        }
    }

    /**
     * Finish the login with a code
     *
     * @return void
     */
    #[Invokable]
    public function login(): void
    {
        $url = '';

        $worked = $this->attempt(function () use (&$url): void {
            $url = (new Challenge())->complete(['code' => $this->code, 'recovery' => $this->recovery]);
        });

        $this->code = '';

        if ($worked) {
            $this->redirect($url, false);
        }
    }

    /**
     * Switch between the app and a recovery code
     *
     * @return void
     */
    #[Invokable]
    public function switchMethod(): void
    {
        $this->recovery = !$this->recovery;
        $this->code = '';
        $this->resetValidation();
    }

    /**
     * Render the page
     *
     * @return mixed
     */
    public function render(): mixed
    {
        return view('foyer.auth.two-factor-challenge');
    }
}
