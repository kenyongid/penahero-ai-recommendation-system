<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    // START Akses panel admin
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (!$user?->is_admin || !hash_equals(
            hash('sha256', $user->getAuthPassword()),
            (string) $request->session()->get('admin_password_fingerprint'),
        )) {
            return redirect()->route('admin.login');
        }

        $response = $next($request);
        $response->headers->set('Cache-Control', 'private, no-store');

        return $response;
    }
    // END Akses panel admin
}
