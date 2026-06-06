<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRegistrationComplete
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (!$user->isRegistrationComplete()) {
            return redirect()->route('register.step2', ['role' => $user->role])
                ->with('warning', 'Please complete your registration to continue.');
        }

        return $next($request);
    }
}