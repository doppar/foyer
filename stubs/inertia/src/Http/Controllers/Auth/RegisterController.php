<?php

namespace App\Http\Controllers\Auth;

use App\Auth\Registration;
use App\Http\Controllers\Controller;
use Doppar\InertiaBridge\Facades\Inertia;
use Phaseolies\Http\Request;
use Phaseolies\Http\Response;

class RegisterController extends Controller
{
    /**
     * Show the form to create an account
     *
     * @return Response
     */
    public function create(): Response
    {
        abort_if(!Registration::isOpen(), 404);

        return Inertia::render('auth/register');
    }

    /**
     * Create an account and log in
     *
     * @param Request $request
     * @param Registration $registration
     * @return Response
     */
    public function store(Request $request, Registration $registration): Response
    {
        return redirect($registration->register($request->all()));
    }
}
