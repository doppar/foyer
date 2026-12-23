<?php

namespace App\Http\Middleware;

use App\Auth\Registration;
use App\Models\User;
use Closure;
use Doppar\InertiaBridge\Facades\Inertia;
use Doppar\InertiaBridge\Middleware;
use Phaseolies\Http\Request;
use Phaseolies\Http\Response;
use Phaseolies\Support\Facades\Auth;

class HandleFoyerRequests extends Middleware
{
    /**
     * Handle an incoming request
     *
     * @param Request $request
     * @param \Closure(\Phaseolies\Http\Request) $next
     * @return Response
     */
    public function __invoke(Request $request, Closure $next): Response
    {
        $ssr = config('inertia.ssr.enabled');

        config(['inertia.ssr.enabled' => false]);

        Inertia::setRootView('foyer');

        try {
            $response = parent::__invoke($request, $next);
        } finally {
            config(['inertia.ssr.enabled' => $ssr]);
        }

        return $response
            ->setHeader('Cache-Control', 'private, no-store')
            ->setHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    /**
     * Define the props shared with every page
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'site' => [
                'name' => (string) config('app.name'),
                'logo' => (string) config('foyer.logo'),
                'registration' => Registration::isOpen(),
            ],
            'auth' => fn (): array => ['user' => $this->user()],
            'navigation' => fn (): array => Auth::check() ? (array) config('foyer.navigation') : [],
        ];
    }

    /**
     * Get what the pages show about the logged-in user
     *
     * @return array{name: string, email: string}|null
     */
    private function user(): ?array
    {
        $user = Auth::user();

        return $user instanceof User ? ['name' => $user->name, 'email' => $user->email] : null;
    }
}
