<?php

namespace App\Http\Controllers\Auth;

use App\Auth\Login;
use App\Http\Controllers\Controller;
use Doppar\InertiaBridge\Facades\Inertia;
use Phaseolies\Http\Request;
use Phaseolies\Http\Response;

class LoginController extends Controller
{
    /**
     * Show the login form
     *
     * @param Request $request
     * @return Response
     */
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
    public function store(Request $request, Login $login): Response
    {
        return redirect($login->attempt($request->all()));
    }
}
