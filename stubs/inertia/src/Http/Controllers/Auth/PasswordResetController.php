<?php

namespace App\Http\Controllers\Auth;

use App\Auth\PasswordReset;
use App\Http\Controllers\Controller;
use Doppar\InertiaBridge\Facades\Inertia;
use Phaseolies\Http\Request;
use Phaseolies\Http\Response;
use Phaseolies\Support\Router\Attributes\Route;

class PasswordResetController extends Controller
{
    /**
     * Show the form to ask for a link
     *
     * @param Request $request
     * @return Response
     */
    #[Route('/forgot-password', name: 'password.request', middleware: ['guest', 'foyer'])]
    public function create(Request $request): Response
    {
        return Inertia::render('auth/forgot-password', ['status' => $request->session()->pull('status')]);
    }

    /**
     * Email a link to choose a new password
     *
     * @param Request $request
     * @param PasswordReset $reset
     * @return Response
     */
    #[Route('/forgot-password', name: 'password.email', methods: ['POST'], middleware: ['guest', 'foyer'])]
    public function store(Request $request, PasswordReset $reset): Response
    {
        $request->session()->flash('status', $reset->request($request->all()));

        return redirect('/forgot-password');
    }

    /**
     * Show the form to choose a new password
     *
     * @param Request $request
     * @param string $token
     * @return Response
     */
    #[Route('/reset-password/{token}', name: 'password.reset', middleware: ['foyer'])]
    public function edit(Request $request, string $token): Response
    {
        return Inertia::render('auth/reset-password', ['token' => $token, 'email' => (string) $request->input('email')]);
    }

    /**
     * Choose a new password
     *
     * @param Request $request
     * @param PasswordReset $reset
     * @return Response
     */
    #[Route('/reset-password', name: 'password.update', methods: ['POST'], middleware: ['foyer'])]
    public function update(Request $request, PasswordReset $reset): Response
    {
        $reset->complete($request->all());
        $request->session()->flash('status', 'Your password is changed. Log in with the new one.');

        return redirect('/login');
    }
}
