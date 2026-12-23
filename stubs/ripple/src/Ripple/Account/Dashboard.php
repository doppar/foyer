<?php

namespace App\Ripple\Account;

use App\Auth\Devices;
use Doppar\Ripple\Attributes\Layout;
use Doppar\Ripple\Attributes\Locked;
use Doppar\Ripple\Attributes\Title;

#[Layout('foyer.layouts.account')]
#[Title('Dashboard')]
class Dashboard extends AccountPage
{
    #[Locked]
    public bool $twoFactor = false;

    #[Locked]
    public int $recoveryCodesLeft = 0;

    #[Locked]
    public array $devices = [];

    /**
     * Collect what the dashboard shows
     *
     * @return void
     */
    public function mount(): void
    {
        $this->twoFactor = $this->user()->hasTwoFactor();
        $this->recoveryCodesLeft = $this->user()->recoveryCodesLeft();
        $this->devices = Devices::all();
    }

    /**
     * Render the page
     *
     * @return mixed
     */
    public function render(): mixed
    {
        return view('foyer.account.dashboard');
    }
}
