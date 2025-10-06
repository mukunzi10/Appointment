<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Auth;

class CheckSectorMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if(Auth::guard('sector')->check() && Auth::guard('sector')->user()->active_status==1){
            //dd(Auth::guard('sector')->user());
            return $next($request);

        }
        if(Auth::guard('sector')->check() && Auth::guard('sector')->user()->active_status==0){
           // return view('sectorAdmin.changePassword');
            return redirect()->route('sector.changeInfo');
        }
        
    }
}
