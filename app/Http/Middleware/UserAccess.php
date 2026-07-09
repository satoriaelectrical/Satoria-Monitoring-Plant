<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class UserAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        if(Auth::check()){
            if(session()->has('email') && session()->has('name') && session()->has('admin')){
                return $next($request);
            } else {
                return redirect()->route('loginPage')->withErrors(['login'=>"expired"])->onlyInput('login');
            }
        }

        return redirect()->route('loginPage')->withErrors(['login'=>"Session has expired"])->onlyInput('login');

    }
}
