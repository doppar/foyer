<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Phaseolies\Http\Response;
use Phaseolies\Support\Facades\Auth;

class LogoutController extends Controller
{
    /**
     * Log out
     *
     * @return Response
     */
    public function __invoke(): Response
    {
        Auth::logout();

        return redirect('/login');
    }
}
