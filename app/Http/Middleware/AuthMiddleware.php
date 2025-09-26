<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!session('student_id')) {
            return redirect()->route('login')->with('error', 'Please login first');
        }
        return $next($request);
    }
}
