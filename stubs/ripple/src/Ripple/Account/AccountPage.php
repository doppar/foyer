<?php

namespace App\Ripple\Account;

use App\Auth\EmailVerification;
use App\Models\User;
use App\Ripple\Concerns\RunsAuthActions;
use Doppar\Ripple\Component;
use Phaseolies\Support\Facades\Auth;

abstract class AccountPage extends Component
{
    use RunsAuthActions;

    /**
     * Check the login before every action
     *
     * @return void
     */
    public function hydrateLifecycle(): void
    {
        $user = Auth::user();

        if (!$user instanceof User) {
            $this->redirect('/login', false);
        }

        if (EmailVerification::isPending($user)) {
            $this->redirect('/verify-email', false);
        }
    }

    /**
     * Get the logged-in user
     *
     * @return User
     */
    protected function user(): User
    {
        /** @var User $user */
        $user = Auth::user();

        return $user;
    }

    /**
     * Show a message in the corner
     *
     * @param string $title
     * @param string|null $description
     * @return void
     */
    protected function toast(string $title, ?string $description = null): void
    {
        $this->dispatchBrowserEvent('toast', ['title' => $title, 'description' => $description]);
    }
}
