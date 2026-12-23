<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Ripple\Auth\ForgotPassword;
use App\Ripple\Auth\Login;
use App\Ripple\Auth\Register;
use App\Ripple\Auth\ResetPassword;
use App\Ripple\Auth\TwoFactorChallenge;
use App\Ripple\Auth\VerifyEmail;
use Doppar\Ripple\Facade\Ripple;
use Phaseolies\Http\Response;
use Phaseolies\Support\Router\Attributes\Route;

class PageController extends Controller
{
    /**
     * Show the login form
     *
     * @return Response
     */
    #[Route('/login', name: 'login', middleware: ['guest'])]
    public function login(): Response
    {
        return Ripple::renderPage(Login::class);
    }

    /**
     * Ask for the code of an authenticator app
     *
     * @return Response
     */
    #[Route('/login/two-factor', name: 'login.two-factor', middleware: ['guest'])]
    public function twoFactor(): Response
    {
        return Ripple::renderPage(TwoFactorChallenge::class);
    }

    /**
     * Show the form to create an account
     *
     * @return Response
     */
    #[Route('/register', name: 'register', middleware: ['guest'])]
    public function register(): Response
    {
        return Ripple::renderPage(Register::class);
    }

    /**
     * Show the form to ask for a link
     *
     * @return Response
     */
    #[Route('/forgot-password', name: 'password.request', middleware: ['guest'])]
    public function forgotPassword(): Response
    {
        return Ripple::renderPage(ForgotPassword::class);
    }

    /**
     * Show the form to choose a new password
     *
     * @param string $token
     * @return Response
     */
    #[Route('/reset-password/{token}', name: 'password.reset')]
    public function resetPassword(string $token): Response
    {
        return Ripple::renderPage(ResetPassword::class, ['token' => $token]);
    }

    /**
     * Ask to confirm the email address
     *
     * @return Response
     */
    #[Route('/verify-email', name: 'verification.notice', middleware: ['auth'])]
    public function verifyEmail(): Response
    {
        return Ripple::renderPage(VerifyEmail::class);
    }
}
