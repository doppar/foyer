<?php

namespace App\Http\Controllers\Account;

use App\Auth\Devices;
use App\Http\Controllers\Controller;
use Doppar\InertiaBridge\Facades\Inertia;
use Phaseolies\Http\Response;
use Phaseolies\Support\Facades\Auth;
use Phaseolies\Support\Router\Attributes\Route;

class DashboardController extends Controller
{
    /**
     * Show the dashboard
     *
     * @return Response
     */
    #[Route('/dashboard', name: 'dashboard', middleware: ['verified', 'auth', 'foyer'])]
    public function __invoke(): Response
    {
        $user = Auth::user();

        return Inertia::render('account/dashboard', [
            'twoFactor' => ['enabled' => $user->hasTwoFactor(), 'recoveryCodesLeft' => $user->recoveryCodesLeft()],
            'devices' => Devices::all(),
        ]);
    }
}
