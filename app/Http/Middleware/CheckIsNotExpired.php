<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckIsNotExpired
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() ) {
            return $next($request);
        } else {
            return  response()->json(["message" => 'Unauthorized ....  Your Account is Expired'], 403);
        }
    }
}
