<?php

namespace Modules\User\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthApi
{
    public function handle(Request $request, Closure $next): Response
    {
         $guard = auth('sanctum');

        if (!$guard->check()) {
            return response()->json(['status' => 'error', 'message' => 'Unauthenticated.'], 401);
        }
        
        Auth::setUser($guard->user());

        return $next($request);
    }
}
