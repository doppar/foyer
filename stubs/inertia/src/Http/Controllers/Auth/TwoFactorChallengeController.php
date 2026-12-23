<?php

namespace App\Http\Controllers\Auth;

use App\Auth\TwoFactorChallenge;
use App\Http\Controllers\Controller;
use Doppar\InertiaBridge\Facades\Inertia;
use Phaseolies\Http\Request;
use Phaseolies\Http\Response;
use Phaseolies\Support\Router\Attributes\Route;

class TwoFactorChallengeController extends Controller
{
    /**
     * Ask for the code of an authenticator app
     *
     * @param TwoFactorChallenge $challenge
     * @return Response
     */
    #[Route('/login/two-factor', name: 'login.two-factor', middleware: ['guest', 'foyer'])]
    public function create(TwoFactorChallenge $challenge): Response
    {
        return $challenge->user() === null ? redirect('/login') : Inertia::render('auth/two-factor-challenge');
    }

    /**
     * Finish the login with a code
     *
     * @param Request $request
     * @param TwoFactorChallenge $challenge
     * @return Response
     */
    #[Route('/login/two-factor', name: 'login.two-factor.store', methods: ['POST'], middleware: ['guest', 'foyer'])]
    public function store(Request $request, TwoFactorChallenge $challenge): Response
    {
        return redirect($challenge->complete($request->all()));
    }
}
