<?php

namespace App\Http\Controllers\Account;

use App\Auth\Account;
use App\Auth\Devices;
use App\Auth\TwoFactorSetup;
use App\Http\Controllers\Controller;
use Doppar\InertiaBridge\Facades\Inertia;
use Phaseolies\Http\Request;
use Phaseolies\Http\Response;
use Phaseolies\Support\Facades\Auth;
use Phaseolies\Support\Router\Attributes\Route;

class SecurityController extends Controller
{
    /**
     * Show the two-factor, password and device settings
     *
     * @return Response
     */
    #[Route('/security', name: 'security', middleware: ['verified', 'auth', 'foyer'])]
    public function edit(): Response
    {
        $user = Auth::user();
        $setup = new TwoFactorSetup($user);

        return Inertia::render('account/security', [
            'twoFactor' => ['enabled' => $user->hasTwoFactor(), 'recoveryCodesLeft' => $user->recoveryCodesLeft()],
            'setup' => $setup->pending(),
            'recoveryCodes' => $setup->recoveryCodes(),
            'devices' => Devices::all(),
        ]);
    }

    /**
     * Change the password and log out the other devices
     *
     * @param Request $request
     * @return Response
     */
    #[Route('/security/password', name: 'security.password', methods: ['PUT'], middleware: ['verified', 'auth', 'foyer'])]
    public function updatePassword(Request $request): Response
    {
        (new Account(Auth::user()))->updatePassword($request->all());

        return $this->done('Password changed', 'Your other devices were logged out.');
    }

    /**
     * Log out every device except this one
     *
     * @param Request $request
     * @return Response
     */
    #[Route('/security/sessions', name: 'security.sessions', methods: ['DELETE'], middleware: ['verified', 'auth', 'foyer'])]
    public function destroyOtherSessions(Request $request): Response
    {
        (new Account(Auth::user()))->logoutOtherDevices($request->input('password'));

        return $this->done('Other devices logged out');
    }

    /**
     * Start the setup of two-factor authentication
     *
     * @param Request $request
     * @return Response
     */
    #[Route('/security/two-factor', name: 'security.two-factor', methods: ['POST'], middleware: ['verified', 'auth', 'foyer'])]
    public function startTwoFactor(Request $request): Response
    {
        (new TwoFactorSetup(Auth::user()))->start($request->input('password'));

        return redirect('/security');
    }

    /**
     * Stop the setup of two-factor authentication
     *
     * @return Response
     */
    #[Route('/security/two-factor/setup', name: 'security.two-factor.cancel', methods: ['DELETE'], middleware: ['verified', 'auth', 'foyer'])]
    public function cancelTwoFactor(): Response
    {
        (new TwoFactorSetup(Auth::user()))->cancel();

        return redirect('/security');
    }

    /**
     * Turn two-factor authentication on after a correct code
     *
     * @param Request $request
     * @return Response
     */
    #[Route('/security/two-factor/confirm', name: 'security.two-factor.confirm', methods: ['POST'], middleware: ['verified', 'auth', 'foyer'])]
    public function confirmTwoFactor(Request $request): Response
    {
        (new TwoFactorSetup(Auth::user()))->confirm($request->input('code'));

        return $this->done('Two-factor authentication is on');
    }

    /**
     * Turn two-factor authentication off
     *
     * @param Request $request
     * @return Response
     */
    #[Route('/security/two-factor', name: 'security.two-factor.destroy', methods: ['DELETE'], middleware: ['verified', 'auth', 'foyer'])]
    public function disableTwoFactor(Request $request): Response
    {
        (new TwoFactorSetup(Auth::user()))->disable($request->input('password'));

        return $this->done('Two-factor authentication is off');
    }

    /**
     * Replace the recovery codes
     *
     * @param Request $request
     * @return Response
     */
    #[Route('/security/recovery-codes', name: 'security.recovery-codes', methods: ['POST'], middleware: ['verified', 'auth', 'foyer'])]
    public function replaceRecoveryCodes(Request $request): Response
    {
        (new TwoFactorSetup(Auth::user()))->replaceRecoveryCodes($request->input('password'));

        return $this->done('New recovery codes created');
    }

    /**
     * Stop showing the recovery codes
     *
     * @return Response
     */
    #[Route('/security/recovery-codes', name: 'security.recovery-codes.hide', methods: ['DELETE'], middleware: ['verified', 'auth', 'foyer'])]
    public function hideRecoveryCodes(): Response
    {
        (new TwoFactorSetup(Auth::user()))->hideRecoveryCodes();

        return redirect('/security');
    }

    /**
     * Go back to the page with a message
     *
     * @param string $title
     * @param string|null $description
     * @return Response
     */
    private function done(string $title, ?string $description = null): Response
    {
        Inertia::flash('toast', ['title' => $title, 'description' => $description]);

        return redirect('/security');
    }
}
