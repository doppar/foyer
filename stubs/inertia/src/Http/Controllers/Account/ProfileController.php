<?php

namespace App\Http\Controllers\Account;

use App\Auth\Account;
use App\Http\Controllers\Controller;
use Doppar\InertiaBridge\Facades\Inertia;
use Phaseolies\Http\Request;
use Phaseolies\Http\Response;
use Phaseolies\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * Show the profile form
     *
     * @return Response
     */
    public function edit(): Response
    {
        return Inertia::render('account/profile');
    }

    /**
     * Save the name and email address
     *
     * @param Request $request
     * @return Response
     */
    public function update(Request $request): Response
    {
        (new Account(Auth::user()))->updateProfile($request->all());

        Inertia::flash('toast', ['title' => 'Profile updated']);

        return redirect('/profile');
    }
}
