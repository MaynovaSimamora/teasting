<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;

class CheckTeacher
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || !auth()->user()->isTeacher()) {
            abort(403, 'Akses ditolak. Teacher only!');
        }
        return $next($request);
    }
}
