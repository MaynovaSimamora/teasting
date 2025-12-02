<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;

class CheckStudent
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || !auth()->user()->isStudent()) {
            abort(403, 'Akses ditolak. Student only!');
        }
        return $next($request);
    }
}
