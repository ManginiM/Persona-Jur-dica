<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SimpleAuth
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->session()->has('simple_user')) {
            return $next($request);
        }
        return redirect()->route('simple.login');
    }
}
