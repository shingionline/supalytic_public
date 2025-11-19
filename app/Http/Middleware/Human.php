<?php

namespace App\Http\Middleware;

use Closure;
use App\Helpers\Helpers;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Human
{
    public function handle(Request $request, Closure $next): Response
    {
        $agent  = Helpers::getAgent();
        $isBot  = Helpers::isBot($agent);
        $redirectPage = cookie('redirect', $request->fullUrl(), 60);
        $existingCookie = $request->cookie('human');

        if ($isBot) { return $next($request); }

        return (!$existingCookie) ? redirect('/security')->withCookie($redirectPage) : $next($request);
    }
}
