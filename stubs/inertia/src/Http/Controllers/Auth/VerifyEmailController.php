<?php

namespace App\Http\Controllers\Auth;

use App\Auth\EmailVerification;
use App\Http\Controllers\Controller;
use Doppar\InertiaBridge\Facades\Inertia;
use Phaseolies\Http\Request;
use Phaseolies\Http\Response;
use Phaseolies\Support\Facades\Auth;
use Phaseolies\Support\Router\Attributes\Route;

class VerifyEmailController extends Controller
{
    /**
     * Ask to confirm the email address
     *
     * @param Request $request
     * @return Response
     */
    #[Route('/verify-email', name: 'verification.notice', middleware: ['auth', 'foyer'])]
    public function show(Request $request): Response
    {
        return EmailVerification::isPending(Auth::user())
            ? Inertia::render('auth/verify-email', ['status' => $request->session()->pull('status')])
            : redirect((string) config('foyer.home'));
    }

    /**
     * Email the link again
     *
     * @param Request $request
     * @param EmailVerification $verification
     * @return Response
     */
    #[Route('/verify-email', name: 'verification.send', methods: ['POST'], middleware: ['auth', 'foyer'])]
    public function store(Request $request, EmailVerification $verification): Response
    {
        $verification->resend(Auth::user());
        $request->session()->flash('status', 'We have sent a new link.');

        return redirect('/verify-email');
    }
}
