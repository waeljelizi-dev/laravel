<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class EnsureUserIsActive
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(!$request->user()->is_active){
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            //abort(403, 'Your account is inactive.');
            return redirect()->route('login');
        }
        return $next($request);
    }
}
