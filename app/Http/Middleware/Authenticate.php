<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            // For admin routes, redirect to login
            if($request->routeIs('admin.*')){
                return route('login');
            }
            
            // For doctor routes, redirect to login  
            if($request->routeIs('doctor.*')){
                return route('login');
            }
            
            // For patient routes, redirect to login
            if($request->routeIs('patient.*')){
                return route('login');
            }
            
            // Default redirect to login for all unauthenticated requests
            return route('login');
        }
    }
}