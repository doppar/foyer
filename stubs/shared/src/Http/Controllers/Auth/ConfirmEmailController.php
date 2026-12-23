<?php

namespace App\Http\Controllers\Auth;

use App\Auth\EmailVerification;
use App\Http\Controllers\Controller;
use Phaseolies\Http\Request;
use Phaseolies\Http\Response;
use Phaseolies\Support\Facades\Auth;
use Phaseolies\Support\Router\Attributes\Route;

class ConfirmEmailController extends Controller
{
    /**
     * Confirm an email address with the link that was sent to it
     *
     * @param Request $request
     * @param EmailVerification $verification
     * @param string $user
     * @param string $expires
     * @param string $signature
     * @return Response
     */
    #[Route('/verify-email/{user}/{expires}/{signature}', name: 'verification.verify')]
    public function __invoke(Request $request, EmailVerification $verification, string $user, string $expires, string $signature): Response
    {
        $confirmed = $verification->verify($user, (int) $expires, $signature);

        $request->session()->flash('status', $confirmed
            ? 'Your email address is confirmed.'
            : 'This link is not valid any more. Ask for a new one.');

        return redirect(match (true) {
            !Auth::check() => '/login',
            $confirmed => (string) config('foyer.home'),
            default => '/verify-email',
        });
    }
}
