<?php

namespace App\Http\Controllers\Auth;

use App\Auth\Login;
use App\Http\Controllers\Controller;
use Doppar\InertiaBridge\Facades\Inertia;
use Phaseolies\Http\Request;
use Phaseolies\Http\Response;
use Phaseolies\Support\Router\Attributes\Route;

class LoginController extends Controller
{
    /**
     * Show the login form
     *
     * @param Request $request
     * @return Response
     */
    #[Route('/login', name: 'login', middleware: ['guest', 'foyer'])]
    public function create(Request $request): Response
    {
        return Inertia::render('auth/login', ['status' => $request->session()->pull('status')]);
    }

    /**
     * Log in with an email address and a password
     *
     * @param Request $request
     * @param Login $login
     * @return Response
     */
    #[Route('/login', name: 'login.store', methods: ['POST'], middleware: ['guest', 'foyer'])]
    public function store(Request $request, Login $login): Response
    {
        return redirect($login->attempt($request->all()));
    }
}
