<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class RequireRole
{
    public function handle(Request $request, Closure $next, string $role)
    {
        abort_unless($request->user()?->role === $role, 403, 'Halaman ini tidak tersedia untuk peran akunmu.');
        return $next($request);
    }
}
