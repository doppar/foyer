<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Phaseolies\Http\Response;
use Phaseolies\Support\Facades\Auth;
use Phaseolies\Support\Router\Attributes\Route;

class LogoutController extends Controller
{
    /**
     * Log out
     *
     * @return Response
     */
    #[Route('/logout', name: 'logout', methods: ['POST'])]
    public function __invoke(): Response
    {
        Auth::logout();

        return redirect('/login');
    }
}
