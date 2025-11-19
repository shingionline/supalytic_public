<?php

namespace App\Http\Middleware;

use Closure;
use App\Helpers\Helpers;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockMobile
{
    public function handle(Request $request, Closure $next): Response
    {
        $agent = Helpers::getAgent();

        if (Helpers::isMobile($agent)) {
            return redirect('/mobile');
        }

        return $next($request);
    }
}
