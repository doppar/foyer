<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Ripple\Account\Dashboard;
use App\Ripple\Account\Profile;
use App\Ripple\Account\Security;
use Doppar\Ripple\Facade\Ripple;
use Phaseolies\Http\Response;
use Phaseolies\Support\Router\Attributes\Route;

class PageController extends Controller
{
    /**
     * Show the dashboard
     *
     * @return Response
     */
    #[Route('/dashboard', name: 'dashboard', middleware: ['verified', 'auth'])]
    public function dashboard(): Response
    {
        return Ripple::renderPage(Dashboard::class);
    }

    /**
     * Show the profile form
     *
     * @return Response
     */
    #[Route('/profile', name: 'profile', middleware: ['verified', 'auth'])]
    public function profile(): Response
    {
        return Ripple::renderPage(Profile::class);
    }

    /**
     * Show the two-factor, password and device settings
     *
     * @return Response
     */
    #[Route('/security', name: 'security', middleware: ['verified', 'auth'])]
    public function security(): Response
    {
        return Ripple::renderPage(Security::class);
    }
}
