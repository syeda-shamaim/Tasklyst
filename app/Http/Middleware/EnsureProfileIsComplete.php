<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Custom middleware: makes sure the logged-in user has completed their profile.
 *
 * A profile only gets saved when the profile form passes validation
 * (phone and job title are required), so "the user has a profile"
 * means "the profile is complete".
 *
 * Registered with the alias "profile.complete" in bootstrap/app.php.
 */
class EnsureProfileIsComplete
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()->profile === null) {
            return redirect()->route('profile.edit')
                ->with('warning', 'Please complete your profile before continuing.');
        }

        // Profile is complete: let the request continue to the controller.
        return $next($request);
    }
}
