<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminBasicAuth
{
    public function handle(Request $request, Closure $next)
    {
        $user = env('ADMIN_USER');
        $pass = env('ADMIN_PASS');

        if (!$user || !$pass) {
            abort(503, 'Faltan ADMIN_USER/ADMIN_PASS en .env');
        }

        if ($request->getUser() === $user && $request->getPassword() === $pass) {
            return $next($request);
        }

        return response('Auth requerida', 401, [
            'WWW-Authenticate' => 'Basic realm="Admin"',
        ]);
    }
}
