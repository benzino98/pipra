<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Ensures the authenticated user belongs to at least one organisation
 * before accessing application-submission routes.
 * Exempts: org creation and profile pages.
 */
class EnsureHasOrganisation
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->organisations()->exists()) {
            return redirect()->route('portal.org.create')
                ->with('info', 'Please complete your organisation profile before submitting applications.');
        }

        return $next($request);
    }
}
