<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Perfil
{
    public function handle(Request $request, Closure $next, string ...$perfis)
    {
        abort_unless(in_array($request->user()?->perfil, $perfis, true), 403);

        return $next($request);
    }
}
