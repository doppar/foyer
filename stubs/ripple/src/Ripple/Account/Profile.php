<?php

namespace App\Ripple\Account;

use App\Auth\Account;
use Doppar\Ripple\Attributes\Invokable;
use Doppar\Ripple\Attributes\Layout;
use Doppar\Ripple\Attributes\Locked;
use Doppar\Ripple\Attributes\Title;

#[Layout('foyer.layouts.account')]
#[Title('Profile')]
class Profile extends AccountPage
{
    public string $name = '';

    public string $email = '';

    public string $current_password = '';

    #[Locked]
    public string $savedEmail = '';

    /**
     * Fill the form
     *
     * @return void
     */
    public function mount(): void
    {
        $this->name = $this->user()->name;
        $this->email = $this->savedEmail = $this->user()->email;
    }

    /**
     * Save the name and email address
     *
     * @return void
     */
    #[Invokable]
    public function save(): void
    {
        $worked = $this->attempt(fn () => (new Account($this->user()))->updateProfile([
            'name' => $this->name,
            'email' => $this->email,
            'current_password' => $this->current_password,
        ]));

        $this->current_password = '';

        if ($worked) {
            session()->flash('toast', ['title' => 'Profile updated']);
            $this->redirect('/profile');
        }
    }

    /**
     * Render the page
     *
     * @return mixed
     */
    public function render(): mixed
    {
        return view('foyer.account.profile');
    }
}
